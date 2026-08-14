<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">Manage Recruiters</h1>

<?php if (empty($recruiters)): ?>
    <div class="alert alert-info">No recruiters registered yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>HR Contact</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recruiters as $recruiter): ?>
                    <?php
                        $statusColor = match ($recruiter['Status']) {
                            'Approved' => 'success',
                            'Pending'  => 'warning text-dark',
                            default    => 'secondary',
                        };
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($recruiter['Company_Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recruiter['HR_Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recruiter['Email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge bg-<?= $statusColor ?>"><?= htmlspecialchars($recruiter['Status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <?php if ($recruiter['Status'] !== 'Approved'): ?>
                                <form method="post" action="<?= BASE_URL ?>admin/approve/<?= (int) $recruiter['Recruiter_ID'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="btn btn-outline-success btn-sm" type="submit">Approve</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($recruiter['Status'] !== 'Rejected'): ?>
                                <form method="post" action="<?= BASE_URL ?>admin/reject/<?= (int) $recruiter['Recruiter_ID'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">
                                        <?= $recruiter['Status'] === 'Approved' ? 'Revoke' : 'Reject' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
