<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-1"><?= htmlspecialchars($recruiter['Company_Name'], ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($recruiter['Status'] !== 'Approved'): ?>
    <div class="alert alert-warning">
        Your recruiter account is currently <strong><?= htmlspecialchars($recruiter['Status'], ENT_QUOTES, 'UTF-8') ?></strong>.
        Job posting will be available once an admin approves your account.
    </div>
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Your posted jobs:</p>
        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>recruiter/postJob">Post a Job</a>
    </div>

    <?php if (empty($jobs)): ?>
        <div class="alert alert-info">You haven't posted any jobs yet.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Posted On</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($job['Status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($job['Created_At'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>recruiter/applicants/<?= (int) $job['Job_ID'] ?>">Applicants</a>
                                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>recruiter/editJob/<?= (int) $job['Job_ID'] ?>">Edit</a>
                                <form method="post" action="<?= BASE_URL ?>recruiter/toggleJobStatus/<?= (int) $job['Job_ID'] ?>" class="d-inline">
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
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
