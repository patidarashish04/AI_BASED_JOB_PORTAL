<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <h1 class="h3 mb-4">Post a Job</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>recruiter/postJob">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">
                <label class="form-label">Job Title</label>
                <input class="form-control" name="job_title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Required Skills (comma-separated)</label>
                <input class="form-control" name="required_skills" placeholder="PHP, MySQL, JavaScript" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input class="form-control" name="qualification" placeholder="e.g. B.Tech Computer Science">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Minimum Experience (years)</label>
                    <input class="form-control" type="number" step="0.1" min="0" name="experience" value="0">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input class="form-control" name="location" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Salary (annual, optional)</label>
                    <input class="form-control" type="number" step="0.01" min="0" name="salary">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4"></textarea>
            </div>

            <button class="btn btn-primary w-100" type="submit">Post Job</button>
        </form>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
