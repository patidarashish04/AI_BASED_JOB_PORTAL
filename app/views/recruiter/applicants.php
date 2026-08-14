<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-1">Applicants</h1>
<p class="text-muted mb-4"><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></p>

<?php if (empty($applications)): ?>
    <div class="alert alert-info">No applications yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Resume</th>
                    <th>Applied On</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $application): ?>
                    <tr>
                        <td><?= htmlspecialchars($application['Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['Email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['Mobile'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if (!empty($application['Resume_Path'])): ?>
                                <a href="<?= BASE_URL . htmlspecialchars($application['Resume_Path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Download</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($application['Apply_Date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($application['Status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <?php foreach (['Shortlisted' => 'success', 'Selected' => 'primary', 'Rejected' => 'danger'] as $status => $color): ?>
                                <?php if ($application['Status'] !== $status): ?>
                                    <form method="post" action="<?= BASE_URL ?>recruiter/updateApplication/<?= (int) $application['Application_ID'] ?>" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="status" value="<?= $status ?>">
                                        <button class="btn btn-outline-<?= $color ?> btn-sm" type="submit"><?= $status ?></button>
                                    </form>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
