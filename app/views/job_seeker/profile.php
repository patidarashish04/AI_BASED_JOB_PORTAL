<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <h1 class="h3 mb-4">My Profile</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>jobseeker/profile" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="name" value="<?= htmlspecialchars($seeker['Name'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" value="<?= htmlspecialchars($seeker['Email'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile</label>
                    <input class="form-control" name="mobile" value="<?= htmlspecialchars($seeker['Mobile'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience (years)</label>
                    <input class="form-control" type="number" step="0.1" min="0" name="experience" value="<?= htmlspecialchars((string) $seeker['Experience'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Qualification</label>
                <input class="form-control" name="qualification" value="<?= htmlspecialchars($seeker['Qualification'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Skills (comma-separated)</label>
                <input class="form-control" name="skills" value="<?= htmlspecialchars($seeker['Skills'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Preferred Location</label>
                <input class="form-control" name="location" value="<?= htmlspecialchars($seeker['Preferred_Location'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Resume (PDF or Word, max 2MB)</label>
                <input class="form-control" type="file" name="resume" accept=".pdf,.doc,.docx">
                <?php if (!empty($seeker['Resume_Path'])): ?>
                    <div class="form-text">
                        Current resume:
                        <a href="<?= BASE_URL . htmlspecialchars($seeker['Resume_Path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Download</a>
                    </div>
                <?php endif; ?>
            </div>

            <button class="btn btn-primary w-100" type="submit">Save Changes</button>
        </form>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
