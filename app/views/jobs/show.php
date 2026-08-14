<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="text-muted mb-0"><?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <?php if ($score !== null): ?>
        <?php $scoreClass = $score >= 75 ? 'success' : ($score >= 50 ? 'warning text-dark' : 'secondary'); ?>
        <span class="badge bg-<?= $scoreClass ?> fs-6">Match: <?= number_format($score, 1) ?>%</span>
    <?php endif; ?>
</div>

<dl class="row mb-4">
    <dt class="col-sm-3">Required Skills</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($job['Required_Skills'], ENT_QUOTES, 'UTF-8') ?></dd>

    <dt class="col-sm-3">Qualification</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($job['Qualification'] ?? '-', ENT_QUOTES, 'UTF-8') ?></dd>

    <dt class="col-sm-3">Experience Required</dt>
    <dd class="col-sm-9"><?= htmlspecialchars((string) $job['Experience'], ENT_QUOTES, 'UTF-8') ?> yrs</dd>

    <dt class="col-sm-3">Salary</dt>
    <dd class="col-sm-9"><?= $job['Salary'] !== null ? number_format((float) $job['Salary'], 0) : 'Not disclosed' ?></dd>

    <?php if (!empty($job['Description'])): ?>
        <dt class="col-sm-3">Description</dt>
        <dd class="col-sm-9"><?= nl2br(htmlspecialchars($job['Description'], ENT_QUOTES, 'UTF-8')) ?></dd>
    <?php endif; ?>
</dl>

<?php if (!Auth::check()): ?>
    <a class="btn btn-primary" href="<?= BASE_URL ?>auth/login">Log in as a job seeker to apply</a>
<?php elseif (Auth::role() === 'job_seeker'): ?>
    <?php if ($application !== null): ?>
        <span class="badge bg-info fs-6">Application Status: <?= htmlspecialchars($application['Status'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php else: ?>
        <form method="post" action="<?= BASE_URL ?>job/apply/<?= (int) $job['Job_ID'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-primary" type="submit">Apply Now</button>
        </form>
    <?php endif; ?>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
