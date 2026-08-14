<?php require APP_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1">Welcome, <?= htmlspecialchars($seeker['Name'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="text-muted mb-0">Here are your top AI-matched job recommendations.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>jobseeker/profile">Edit Profile</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>job">Browse All Jobs</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4"><strong>Qualification:</strong> <?= htmlspecialchars($seeker['Qualification'] ?? '-', ENT_QUOTES, 'UTF-8') ?></div>
    <div class="col-md-4"><strong>Experience:</strong> <?= htmlspecialchars((string) $seeker['Experience'], ENT_QUOTES, 'UTF-8') ?> yrs</div>
    <div class="col-md-4"><strong>Preferred Location:</strong> <?= htmlspecialchars($seeker['Preferred_Location'] ?? '-', ENT_QUOTES, 'UTF-8') ?></div>
</div>

<?php if (empty($recommendations)): ?>
    <div class="alert alert-info">No matching jobs found yet. Check back soon.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Salary</th>
                    <th>Match Score</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recommendations as $job): ?>
                    <?php $score = (float) $job['Match_Score']; ?>
                    <tr>
                        <td><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $job['Salary'] !== null ? number_format((float) $job['Salary'], 0) : '-' ?></td>
                        <td>
                            <span class="badge bg-<?= $score >= 75 ? 'success' : ($score >= 50 ? 'warning text-dark' : 'secondary') ?>">
                                <?= number_format($score, 1) ?>%
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>job/show/<?= (int) $job['Job_ID'] ?>">View / Apply</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
