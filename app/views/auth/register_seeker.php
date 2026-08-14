<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 mb-4">Job Seeker Registration</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>auth/registerSeeker">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile</label>
                    <input class="form-control" name="mobile" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="password" minlength="6" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input class="form-control" name="qualification" placeholder="e.g. B.Tech Computer Science">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience (years)</label>
                    <input class="form-control" type="number" step="0.1" min="0" name="experience" value="0">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Skills (comma-separated)</label>
                <input class="form-control" name="skills" placeholder="PHP, MySQL, JavaScript">
            </div>

            <div class="mb-3">
                <label class="form-label">Preferred Location</label>
                <input class="form-control" name="location">
            </div>

            <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
