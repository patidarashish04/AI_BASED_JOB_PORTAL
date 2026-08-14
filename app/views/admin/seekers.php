<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">Manage Job Seekers</h1>

<?php if (empty($seekers)): ?>
    <div class="alert alert-info">No job seekers registered yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seekers as $seeker): ?>
                    <tr>
                        <td><?= htmlspecialchars($seeker['Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($seeker['Email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($seeker['Mobile'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge bg-<?= $seeker['Status'] === 'Active' ? 'success' : 'secondary' ?>">
                                <?= htmlspecialchars($seeker['Status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($seeker['Created_At'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="post" action="<?= BASE_URL ?>admin/toggleSeekerStatus/<?= (int) $seeker['User_ID'] ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="btn btn-outline-<?= $seeker['Status'] === 'Active' ? 'warning' : 'success' ?> btn-sm" type="submit">
                                    <?= $seeker['Status'] === 'Active' ? 'Suspend' : 'Reactivate' ?>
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
