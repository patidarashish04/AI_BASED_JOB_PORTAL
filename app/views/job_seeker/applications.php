<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">My Applications</h1>

<?php if (empty($applications)): ?>
    <div class="alert alert-info">You haven't applied to any jobs yet. <a href="<?= BASE_URL ?>job">Browse open jobs</a>.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Salary</th>
                    <th>Applied On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $application): ?>
                    <tr>
                        <td><?= htmlspecialchars($application['Job_Title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['Location'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $application['Salary'] !== null ? number_format((float) $application['Salary'], 0) : '-' ?></td>
                        <td><?= htmlspecialchars($application['Apply_Date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($application['Status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
