<?php
declare(strict_types=1);

class RecruiterController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('recruiter');

        $recruiterId = (int) Auth::id();
        $recruiter = $this->model('RecruiterModel')->findById($recruiterId);
        $jobs = $this->model('JobModel')->byRecruiter($recruiterId);

        $this->view('recruiter/dashboard', [
            'title'     => 'Recruiter Dashboard',
            'recruiter' => $recruiter,
            'jobs'      => $jobs,
        ]);
    }

    public function postJob(): void
    {
        Auth::requireRole('recruiter');

        $recruiterId = (int) Auth::id();
        $recruiter = $this->model('RecruiterModel')->findById($recruiterId);

        if ($recruiter === false || $recruiter['Status'] !== 'Approved') {
            $this->redirect('recruiter/dashboard');
            return;
        }

        if ($this->isPost()) {
            $this->handlePostJob($recruiterId);
            return;
        }

        $this->view('recruiter/post_job', ['title' => 'Post a Job']);
    }

    private function handlePostJob(int $recruiterId): void
    {
        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('recruiter/post_job', ['title' => 'Post a Job', 'error' => 'Invalid or expired form submission.']);
            return;
        }

        $title = trim((string) $this->input('job_title', ''));
        $skills = trim((string) $this->input('required_skills', ''));
        $qualification = trim((string) $this->input('qualification', ''));
        $experience = (float) $this->input('experience', 0);
        $salaryRaw = trim((string) $this->input('salary', ''));
        $salary = $salaryRaw === '' ? null : (float) $salaryRaw;
        $location = trim((string) $this->input('location', ''));
        $description = trim((string) $this->input('description', ''));

        if ($title === '' || $skills === '' || $location === '') {
            $this->view('recruiter/post_job', [
                'title' => 'Post a Job',
                'error' => 'Job title, required skills, and location are mandatory.',
            ]);
            return;
        }

        $jobId = $this->model('JobModel')->create([
            'recruiter_id'  => $recruiterId,
            'title'         => $title,
            'skills'        => $skills,
            'qualification' => $qualification,
            'experience'    => $experience,
            'salary'        => $salary,
            'location'      => $location,
            'description'   => $description,
        ]);

        (new MatchingEngine())->generateForJob($jobId);

        Flash::success('Job posted successfully.');
        $this->redirect('recruiter/dashboard');
    }

    public function editJob(mixed $jobId): void
    {
        Auth::requireRole('recruiter');
        $jobId = (int) $jobId;

        $job = $this->model('JobModel')->findById($jobId);
        if ($job === false || (int) $job['Recruiter_ID'] !== (int) Auth::id()) {
            http_response_code(403);
            echo 'You do not have access to this job.';
            return;
        }

        if ($this->isPost()) {
            $this->handleEditJob($jobId, $job);
            return;
        }

        $this->view('recruiter/edit_job', ['title' => 'Edit Job', 'job' => $job]);
    }

    private function handleEditJob(int $jobId, array $job): void
    {
        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('recruiter/edit_job', ['title' => 'Edit Job', 'job' => $job, 'error' => 'Invalid or expired form submission.']);
            return;
        }

        $title = trim((string) $this->input('job_title', ''));
        $skills = trim((string) $this->input('required_skills', ''));
        $qualification = trim((string) $this->input('qualification', ''));
        $experience = (float) $this->input('experience', 0);
        $salaryRaw = trim((string) $this->input('salary', ''));
        $salary = $salaryRaw === '' ? null : (float) $salaryRaw;
        $location = trim((string) $this->input('location', ''));
        $description = trim((string) $this->input('description', ''));

        if ($title === '' || $skills === '' || $location === '') {
            $this->view('recruiter/edit_job', [
                'title' => 'Edit Job',
                'job'   => $job,
                'error' => 'Job title, required skills, and location are mandatory.',
            ]);
            return;
        }

        $this->model('JobModel')->update($jobId, [
            'title'         => $title,
            'skills'        => $skills,
            'qualification' => $qualification,
            'experience'    => $experience,
            'salary'        => $salary,
            'location'      => $location,
            'description'   => $description,
        ]);

        // Requirements changed, so cached seeker match scores for this job are stale.
        (new MatchingEngine())->generateForJob($jobId);

        Flash::success('Job updated successfully.');
        $this->redirect('recruiter/dashboard');
    }

    public function toggleJobStatus(mixed $jobId): void
    {
        Auth::requireRole('recruiter');
        $jobId = (int) $jobId;

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $jobModel = $this->model('JobModel');
        $job = $jobModel->findById($jobId);
        if ($job === false || (int) $job['Recruiter_ID'] !== (int) Auth::id()) {
            http_response_code(403);
            echo 'You do not have access to this job.';
            return;
        }

        $newStatus = $job['Status'] === 'Open' ? 'Closed' : 'Open';
        $jobModel->updateStatus($jobId, $newStatus);

        Flash::success('Job marked as ' . $newStatus . '.');
        $this->redirect('recruiter/dashboard');
    }

    public function applicants(mixed $jobId): void
    {
        Auth::requireRole('recruiter');
        $jobId = (int) $jobId;

        $job = $this->model('JobModel')->findById($jobId);
        if ($job === false || (int) $job['Recruiter_ID'] !== (int) Auth::id()) {
            http_response_code(403);
            echo 'You do not have access to this job.';
            return;
        }

        $applications = $this->model('ApplicationModel')->byJob($jobId);

        $this->view('recruiter/applicants', [
            'title'        => 'Applicants: ' . $job['Job_Title'],
            'job'          => $job,
            'applications' => $applications,
        ]);
    }

    public function updateApplication(mixed $id): void
    {
        Auth::requireRole('recruiter');
        $id = (int) $id;

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $status = (string) $this->input('status', '');
        if (!in_array($status, ['Shortlisted', 'Rejected', 'Selected'], true)) {
            http_response_code(400);
            echo 'Invalid status.';
            return;
        }

        $applicationModel = $this->model('ApplicationModel');
        $application = $applicationModel->findById($id);
        if ($application === false) {
            http_response_code(404);
            echo 'Application not found.';
            return;
        }

        $job = $this->model('JobModel')->findById((int) $application['Job_ID']);
        if ($job === false || (int) $job['Recruiter_ID'] !== (int) Auth::id()) {
            http_response_code(403);
            echo 'You do not have access to this application.';
            return;
        }

        $applicationModel->updateStatus($id, $status);

        Flash::success('Application marked as ' . $status . '.');
        $this->redirect('recruiter/applicants/' . $application['Job_ID']);
    }
}
