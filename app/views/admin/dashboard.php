<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">Admin Dashboard</h1>

<div class="row mb-4 g-3">
    <div class="col-md-4">
        <a class="card text-center text-decoration-none text-reset" href="<?= BASE_URL ?>admin/seekers">
            <div class="card-body">
                <div class="fs-2 fw-bold"><?= (int) $seekerCount ?></div>
                <div class="text-muted">Job Seekers</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a class="card text-center text-decoration-none text-reset" href="<?= BASE_URL ?>admin/recruiters">
            <div class="card-body">
                <div class="fs-2 fw-bold"><?= (int) $approvedCount ?></div>
                <div class="text-muted">Approved Recruiters</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a class="card text-center text-decoration-none text-reset" href="<?= BASE_URL ?>admin/jobs">
            <div class="card-body">
                <div class="fs-2 fw-bold"><?= (int) $jobCount ?></div>
                <div class="text-muted">Open Jobs</div>
            </div>
        </a>
    </div>
</div>

<h2 class="h5 mb-3">Pending Recruiter Approvals</h2>

<?php if (empty($pendingRecruiters)): ?>
    <div class="alert alert-info">No pending recruiter approvals.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>HR Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingRecruiters as $recruiter): ?>
                    <tr>
                        <td><?= htmlspecialchars($recruiter['Company_Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recruiter['HR_Name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recruiter['Email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="post" action="<?= BASE_URL ?>admin/approve/<?= (int) $recruiter['Recruiter_ID'] ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="btn btn-success btn-sm" type="submit">Approve</button>
                            </form>
                            <form method="post" action="<?= BASE_URL ?>admin/reject/<?= (int) $recruiter['Recruiter_ID'] ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="btn btn-danger btn-sm" type="submit">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
