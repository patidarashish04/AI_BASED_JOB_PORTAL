<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="p-5 mb-4 bg-light rounded-3">
    <h1 class="display-5 fw-bold">AI-Based Job Portal</h1>
    <p class="col-md-8 fs-4">
        Get job recommendations matched to your skills, experience,
        qualification, and preferred location by our AI scoring engine.
    </p>
    <?php if (!Auth::check()): ?>
        <a class="btn btn-primary btn-lg me-2" href="<?= BASE_URL ?>auth/registerSeeker">Find Jobs</a>
        <a class="btn btn-outline-secondary btn-lg" href="<?= BASE_URL ?>auth/registerRecruiter">Hire Talent</a>
    <?php elseif (Auth::role() === 'job_seeker'): ?>
        <a class="btn btn-primary btn-lg" href="<?= BASE_URL ?>jobseeker/dashboard">Go to My Dashboard</a>
    <?php elseif (Auth::role() === 'recruiter'): ?>
        <a class="btn btn-primary btn-lg" href="<?= BASE_URL ?>recruiter/dashboard">Go to My Dashboard</a>
    <?php elseif (Auth::role() === 'admin'): ?>
        <a class="btn btn-primary btn-lg" href="<?= BASE_URL ?>admin/dashboard">Go to Admin Dashboard</a>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
