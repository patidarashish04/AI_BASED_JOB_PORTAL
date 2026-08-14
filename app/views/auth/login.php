<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-4">Login</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>auth/login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">
                <label class="form-label" for="role">I am a</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="job_seeker">Job Seeker</option>
                    <option value="recruiter">Recruiter</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email / Username</label>
                <input class="form-control" type="text" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>

        <p class="mt-3 small">
            New job seeker? <a href="<?= BASE_URL ?>auth/registerSeeker">Register here</a>.<br>
            New recruiter? <a href="<?= BASE_URL ?>auth/registerRecruiter">Register here</a>.
        </p>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
