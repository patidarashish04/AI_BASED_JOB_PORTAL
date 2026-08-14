<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <h1 class="h3 mb-4">Edit Job</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>recruiter/editJob/<?= (int) $job['Job_ID'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">
                <label class="form-label">Job Title</label>
                <input class="form-control" name="job_title" value="<?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Required Skills (comma-separated)</label>
                <input class="form-control" name="required_skills" value="<?= htmlspecialchars($job['Required_Skills'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input class="form-control" name="qualification" value="<?= htmlspecialchars($job['Qualification'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Minimum Experience (years)</label>
                    <input class="form-control" type="number" step="0.1" min="0" name="experience" value="<?= htmlspecialchars((string) $job['Experience'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input class="form-control" name="location" value="<?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Salary (annual, optional)</label>
                    <input class="form-control" type="number" step="0.01" min="0" name="salary" value="<?= $job['Salary'] !== null ? htmlspecialchars((string) $job['Salary'], ENT_QUOTES, 'UTF-8') : '' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($job['Description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button class="btn btn-primary w-100" type="submit">Save Changes</button>
        </form>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
