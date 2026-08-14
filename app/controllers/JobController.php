<?php
declare(strict_types=1);

class JobController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        $keyword = trim((string) $this->input('q', ''));
        $location = trim((string) $this->input('location', ''));
        $qualification = trim((string) $this->input('qualification', ''));
        $page = max(1, (int) $this->input('page', 1));

        $jobModel = $this->model('JobModel');
        $total = $jobModel->searchCount($keyword, $location, $qualification);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($page, $totalPages);

        $jobs = $jobModel->search($keyword, $location, $qualification, self::PER_PAGE, ($page - 1) * self::PER_PAGE);

        $this->view('jobs/index', [
            'title'         => 'Browse Jobs',
            'jobs'          => $jobs,
            'keyword'       => $keyword,
            'location'      => $location,
            'qualification' => $qualification,
            'page'          => $page,
            'totalPages'    => $totalPages,
        ]);
    }

    // $id arrives as a string route param; kept untyped to avoid a
    // strict_types TypeError from App::run()'s call_user_func_array.
    public function show(mixed $id): void
    {
        $id = (int) $id;
        $job = $this->model('JobModel')->findById($id);

        if ($job === false) {
            http_response_code(404);
            echo 'Job not found.';
            return;
        }

        $application = null;
        $score = null;

        if (Auth::check() && Auth::role() === 'job_seeker') {
            $userId = (int) Auth::id();
            $foundApplication = $this->model('ApplicationModel')->findByUserAndJob($userId, $id);
            $application = $foundApplication === false ? null : $foundApplication;
            $seeker = $this->model('JobSeekerModel')->findById($userId);
            if ($seeker !== false) {
                $score = (new MatchingEngine())->calculate($seeker, $job);
            }
        }

        $this->view('jobs/show', [
            'title'       => $job['Job_Title'],
            'job'         => $job,
            'application' => $application,
            'score'       => $score,
        ]);
    }

    public function apply(mixed $id): void
    {
        Auth::requireRole('job_seeker');
        $id = (int) $id;

        if (!$this->isPost() || !Csrf::verify((string) $this->input('csrf_token', ''))) {
            http_response_code(400);
            echo 'Invalid request.';
            return;
        }

        $job = $this->model('JobModel')->findById($id);
        if ($job === false) {
            http_response_code(404);
            echo 'Job not found.';
            return;
        }

        $applicationModel = $this->model('ApplicationModel');
        $userId = (int) Auth::id();

        if ($applicationModel->findByUserAndJob($userId, $id) === false) {
            $applicationModel->create($userId, $id);
            Flash::success('Application submitted.');
        } else {
            Flash::info('You have already applied to this job.');
        }

        $this->redirect('job/show/' . $id);
    }
}
