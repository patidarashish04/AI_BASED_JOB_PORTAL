<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 mb-4">Recruiter Registration</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <p class="text-muted small">New recruiter accounts require admin approval before you can log in.</p>

        <form method="post" action="<?= BASE_URL ?>auth/registerRecruiter">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Company Name</label>
                    <input class="form-control" name="company_name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">HR Contact Name</label>
                    <input class="form-control" name="hr_name" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile</label>
                    <input class="form-control" name="mobile" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <input class="form-control" name="address">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" minlength="6" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
