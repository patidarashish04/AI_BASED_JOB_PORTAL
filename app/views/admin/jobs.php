<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">Manage Jobs</h1>

<?php if (empty($jobs)): ?>
    <div class="alert alert-info">No jobs posted yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Posted On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($job['Company_Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge bg-<?= $job['Status'] === 'Open' ? 'success' : 'secondary' ?>">
                                <?= htmlspecialchars($job['Status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($job['Created_At'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>job/show/<?= (int) $job['Job_ID'] ?>">View</a>
                            <form method="post" action="<?= BASE_URL ?>admin/toggleJobStatus/<?= (int) $job['Job_ID'] ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="btn btn-outline-<?= $job['Status'] === 'Open' ? 'warning' : 'success' ?> btn-sm" type="submit">
                                    <?= $job['Status'] === 'Open' ? 'Close' : 'Reopen' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
