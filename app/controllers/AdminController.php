<?php
declare(strict_types=1);

class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('admin');

        $recruiterModel = $this->model('RecruiterModel');

        $this->view('admin/dashboard', [
            'title'             => 'Admin Dashboard',
            'pendingRecruiters' => $recruiterModel->allPending(),
            'approvedCount'     => $recruiterModel->countApproved(),
            'seekerCount'       => $this->model('JobSeekerModel')->count(),
            'jobCount'          => $this->model('JobModel')->countOpen(),
        ]);
    }

    // $id arrives as a string route param; typed here as mixed to avoid a
    // strict_types TypeError from App::run()'s call_user_func_array.
    public function approve(mixed $id): void
    {
        $this->updateRecruiterStatus((int) $id, 'Approved');
    }

    public function reject(mixed $id): void
    {
        $this->updateRecruiterStatus((int) $id, 'Rejected');
    }

    private function updateRecruiterStatus(int $id, string $status): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $this->model('RecruiterModel')->updateStatus($id, $status);

        Flash::success('Recruiter ' . strtolower($status) . '.');
        $this->redirect('admin/recruiters');
    }

    public function seekers(): void
    {
        Auth::requireRole('admin');

        $this->view('admin/seekers', [
            'title'   => 'Manage Job Seekers',
            'seekers' => $this->model('JobSeekerModel')->listAll(),
        ]);
    }

    public function toggleSeekerStatus(mixed $id): void
    {
        Auth::requireRole('admin');
        $id = (int) $id;

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $seekerModel = $this->model('JobSeekerModel');
        $seeker = $seekerModel->findById($id);
        if ($seeker === false) {
            http_response_code(404);
            echo 'Job seeker not found.';
            return;
        }

        $newStatus = $seeker['Status'] === 'Active' ? 'Inactive' : 'Active';
        $seekerModel->updateStatus($id, $newStatus);

        Flash::success('Job seeker marked as ' . $newStatus . '.');
        $this->redirect('admin/seekers');
    }

    public function recruiters(): void
    {
        Auth::requireRole('admin');

        $this->view('admin/recruiters', [
            'title'      => 'Manage Recruiters',
            'recruiters' => $this->model('RecruiterModel')->listAll(),
        ]);
    }

    public function jobs(): void
    {
        Auth::requireRole('admin');

        $this->view('admin/jobs', [
            'title' => 'Manage Jobs',
            'jobs'  => $this->model('JobModel')->listAllForAdmin(),
        ]);
    }

    public function toggleJobStatus(mixed $id): void
    {
        Auth::requireRole('admin');
        $id = (int) $id;

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $jobModel = $this->model('JobModel');
        $job = $jobModel->findById($id);
        if ($job === false) {
            http_response_code(404);
            echo 'Job not found.';
            return;
        }

        $newStatus = $job['Status'] === 'Open' ? 'Closed' : 'Open';
        $jobModel->updateStatus($id, $newStatus);

        Flash::success('Job marked as ' . $newStatus . '.');
        $this->redirect('admin/jobs');
    }
}
