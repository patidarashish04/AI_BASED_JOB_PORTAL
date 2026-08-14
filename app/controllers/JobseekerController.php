<?php
declare(strict_types=1);

class JobseekerController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('job_seeker');

        $userId = (int) Auth::id();
        $seeker = $this->model('JobSeekerModel')->findById($userId);

        (new MatchingEngine())->generateForSeeker($userId);
        $recommendations = $this->model('RecommendationModel')->topForUser($userId, 10);

        $this->view('job_seeker/dashboard', [
            'title'           => 'My Dashboard',
            'seeker'          => $seeker,
            'recommendations' => $recommendations,
        ]);
    }

    public function applications(): void
    {
        Auth::requireRole('job_seeker');

        $applications = $this->model('ApplicationModel')->byUser((int) Auth::id());

        $this->view('job_seeker/applications', [
            'title'        => 'My Applications',
            'applications' => $applications,
        ]);
    }

    public function profile(): void
    {
        Auth::requireRole('job_seeker');

        $seeker = $this->model('JobSeekerModel')->findById((int) Auth::id());

        if ($this->isPost()) {
            $this->handleUpdateProfile($seeker);
            return;
        }

        $this->view('job_seeker/profile', ['title' => 'My Profile', 'seeker' => $seeker]);
    }

    private function handleUpdateProfile(array $seeker): void
    {
        $userId = (int) Auth::id();

        if (!Csrf::verify((string) $this->input('csrf_token', ''))) {
            $this->view('job_seeker/profile', ['title' => 'My Profile', 'seeker' => $seeker, 'error' => 'Invalid or expired form submission.']);
            return;
        }

        $name = trim((string) $this->input('name', ''));
        $mobile = trim((string) $this->input('mobile', ''));
        $qualification = trim((string) $this->input('qualification', ''));
        $experience = (float) $this->input('experience', 0);
        $skills = trim((string) $this->input('skills', ''));
        $location = trim((string) $this->input('location', ''));

        if ($name === '' || $mobile === '') {
            $this->view('job_seeker/profile', ['title' => 'My Profile', 'seeker' => $seeker, 'error' => 'Name and mobile are required.']);
            return;
        }

        try {
            $resumePath = $this->handleResumeUpload($userId);
        } catch (RuntimeException $e) {
            $this->view('job_seeker/profile', ['title' => 'My Profile', 'seeker' => $seeker, 'error' => $e->getMessage()]);
            return;
        }

        $seekerModel = $this->model('JobSeekerModel');
        $seekerModel->update($userId, [
            'name'          => $name,
            'mobile'        => $mobile,
            'qualification' => $qualification,
            'experience'    => $experience,
            'skills'        => $skills,
            'location'      => $location,
        ]);

        if ($resumePath !== null) {
            $seekerModel->updateResumePath($userId, $resumePath);
        }

        // Skills/experience/qualification/location just changed, so cached scores are stale.
        (new MatchingEngine())->generateForSeeker($userId);

        Flash::success('Profile updated.');
        $this->redirect('jobseeker/profile');
    }

    /**
     * @return string|null Relative path to store, or null when no new file was submitted.
     * @throws RuntimeException on validation failure.
     */
    private function handleResumeUpload(int $userId): ?string
    {
        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Resume upload failed. Please try again.');
        }

        $maxSize = 2 * 1024 * 1024;
        if ($_FILES['resume']['size'] > $maxSize) {
            throw new RuntimeException('Resume must be smaller than 2MB.');
        }

        $allowedExtensions = ['pdf', 'doc', 'docx'];
        $extension = strtolower(pathinfo((string) $_FILES['resume']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException('Resume must be a PDF or Word document.');
        }

        $allowedMimeTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['resume']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedMimeTypes, true)) {
            throw new RuntimeException('Resume file content does not match a PDF or Word document.');
        }

        $filename = 'user_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $destination = ROOT_PATH . '/public/uploads/resumes/' . $filename;

        if (!move_uploaded_file($_FILES['resume']['tmp_name'], $destination)) {
            throw new RuntimeException('Could not save the uploaded resume.');
        }

        return 'uploads/resumes/' . $filename;
    }
}
