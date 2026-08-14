<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'AI Job Portal', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>">AI Job Portal</a>
        <div class="d-flex gap-2 align-items-center">
            <?php if (Auth::check()): ?>
                <?php if (Auth::role() === 'job_seeker'): ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>job">Browse Jobs</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>jobseeker/dashboard">Dashboard</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>jobseeker/applications">My Applications</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>jobseeker/profile">My Profile</a>
                <?php elseif (Auth::role() === 'recruiter'): ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>recruiter/dashboard">Dashboard</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>recruiter/postJob">Post a Job</a>
                <?php elseif (Auth::role() === 'admin'): ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>admin/dashboard">Dashboard</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>admin/seekers">Job Seekers</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>admin/recruiters">Recruiters</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>admin/jobs">Jobs</a>
                <?php endif; ?>
                <span class="navbar-text text-white-50 me-2">
                    <?= htmlspecialchars((string) Auth::name(), ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars((string) Auth::role(), ENT_QUOTES, 'UTF-8') ?>)
                </span>
                <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>auth/logout">Logout</a>
            <?php else: ?>
                <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>auth/login">Login</a>
                <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>auth/registerSeeker">Job Seeker Sign Up</a>
                <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>auth/registerRecruiter">Recruiter Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php foreach (Flash::consume() as $flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endforeach; ?>

<main class="container py-5">
