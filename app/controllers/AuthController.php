<?php
declare(strict_types=1);

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const THROTTLE_WINDOW_SECONDS = 300;

    public function login(): void
    {
        if ($this->isPost()) {
            $this->handleLogin();
            return;
        }

        $this->view('auth/login', ['title' => 'Login']);
    }

    private function handleLogin(): void
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $attemptModel = $this->model('LoginAttemptModel');

        if ($attemptModel->countRecent($ip, self::THROTTLE_WINDOW_SECONDS) >= self::MAX_LOGIN_ATTEMPTS) {
            $this->view('auth/login', [
                'title' => 'Login',
                'error' => 'Too many failed login attempts. Please try again in a few minutes.',
            ]);
            return;
        }

        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('auth/login', ['title' => 'Login', 'error' => 'Invalid or expired form submission. Please try again.']);
            return;
        }

        $role = (string) $this->input('role', '');
        $email = trim((string) $this->input('email', ''));
        $password = (string) $this->input('password', '');

        $identity = match ($role) {
            'job_seeker' => $this->model('JobSeekerModel')->findByEmail($email),
            'recruiter'  => $this->model('RecruiterModel')->findByEmail($email),
            'admin'      => $this->model('AdminModel')->findByUsername($email),
            default      => false,
        };

        if ($identity === false || !password_verify($password, $identity['Password'])) {
            $attemptModel->recordFailure($ip);
            $this->view('auth/login', ['title' => 'Login', 'error' => 'Invalid credentials.']);
            return;
        }

        if ($role === 'recruiter' && $identity['Status'] !== 'Approved') {
            $message = $identity['Status'] === 'Pending'
                ? 'Your recruiter account is pending admin approval.'
                : 'Your recruiter account access has been revoked. Contact the site admin.';
            $this->view('auth/login', ['title' => 'Login', 'error' => $message]);
            return;
        }

        if ($role === 'job_seeker' && $identity['Status'] !== 'Active') {
            $this->view('auth/login', ['title' => 'Login', 'error' => 'Your account has been suspended. Contact the site admin.']);
            return;
        }

        $attemptModel->clear($ip);

        [$idField, $nameField] = match ($role) {
            'job_seeker' => ['User_ID', 'Name'],
            'recruiter'  => ['Recruiter_ID', 'HR_Name'],
            'admin'      => ['Admin_ID', 'Username'],
        };

        Auth::login($role, ['id' => $identity[$idField], 'name' => $identity[$nameField]]);

        $this->redirect(match ($role) {
            'job_seeker' => 'jobseeker/dashboard',
            'recruiter'  => 'recruiter/dashboard',
            'admin'      => 'admin/dashboard',
        });
    }

    public function registerSeeker(): void
    {
        if ($this->isPost()) {
            $this->handleRegisterSeeker();
            return;
        }

        $this->view('auth/register_seeker', ['title' => 'Job Seeker Registration']);
    }

    private function handleRegisterSeeker(): void
    {
        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('auth/register_seeker', ['title' => 'Job Seeker Registration', 'error' => 'Invalid or expired form submission.']);
            return;
        }

        $name = trim((string) $this->input('name', ''));
        $email = trim((string) $this->input('email', ''));
        $mobile = trim((string) $this->input('mobile', ''));
        $password = (string) $this->input('password', '');
        $qualification = trim((string) $this->input('qualification', ''));
        $experience = (float) $this->input('experience', 0);
        $skills = trim((string) $this->input('skills', ''));
        $location = trim((string) $this->input('location', ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mobile === '' || strlen($password) < 6) {
            $this->view('auth/register_seeker', [
                'title' => 'Job Seeker Registration',
                'error' => 'Please provide a valid name, email, mobile number, and a password of at least 6 characters.',
            ]);
            return;
        }

        $seekerModel = $this->model('JobSeekerModel');
        if ($seekerModel->findByEmail($email) !== false) {
            $this->view('auth/register_seeker', ['title' => 'Job Seeker Registration', 'error' => 'An account with this email already exists.']);
            return;
        }

        $seekerModel->create([
            'name'          => $name,
            'email'         => $email,
            'mobile'        => $mobile,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'qualification' => $qualification,
            'experience'    => $experience,
            'skills'        => $skills,
            'location'      => $location,
        ]);

        $this->redirect('auth/login');
    }

    public function registerRecruiter(): void
    {
        if ($this->isPost()) {
            $this->handleRegisterRecruiter();
            return;
        }

        $this->view('auth/register_recruiter', ['title' => 'Recruiter Registration']);
    }

    private function handleRegisterRecruiter(): void
    {
        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('auth/register_recruiter', ['title' => 'Recruiter Registration', 'error' => 'Invalid or expired form submission.']);
            return;
        }

        $company = trim((string) $this->input('company_name', ''));
        $hrName = trim((string) $this->input('hr_name', ''));
        $email = trim((string) $this->input('email', ''));
        $mobile = trim((string) $this->input('mobile', ''));
        $address = trim((string) $this->input('address', ''));
        $password = (string) $this->input('password', '');

        if ($company === '' || $hrName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mobile === '' || strlen($password) < 6) {
            $this->view('auth/register_recruiter', [
                'title' => 'Recruiter Registration',
                'error' => 'Please provide a valid company name, HR contact, email, mobile number, and a password of at least 6 characters.',
            ]);
            return;
        }

        $recruiterModel = $this->model('RecruiterModel');
        if ($recruiterModel->findByEmail($email) !== false) {
            $this->view('auth/register_recruiter', ['title' => 'Recruiter Registration', 'error' => 'An account with this email already exists.']);
            return;
        }

        $recruiterModel->create([
            'company_name' => $company,
            'hr_name'      => $hrName,
            'email'        => $email,
            'mobile'       => $mobile,
            'address'      => $address,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $this->view('auth/login', [
            'title' => 'Login',
            'error' => 'Registration received. An admin must approve your account before you can log in.',
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        session_regenerate_id(true);
        $this->redirect('');
    }
}
