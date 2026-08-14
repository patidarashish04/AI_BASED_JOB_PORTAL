<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h1 class="h3 mb-4">Browse Jobs</h1>

<form method="get" action="<?= BASE_URL ?>job" class="row g-2 mb-4">
    <div class="col-md-4">
        <input class="form-control" type="text" name="q" placeholder="Job title or skill" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-3">
        <input class="form-control" type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-3">
        <input class="form-control" type="text" name="qualification" placeholder="Qualification" value="<?= htmlspecialchars($qualification, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<?php if (empty($jobs)): ?>
    <div class="alert alert-info">No jobs match your search.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Qualification</th>
                    <th>Salary</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td><?= htmlspecialchars($job['Job_Title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($job['Location'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($job['Qualification'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $job['Salary'] !== null ? number_format((float) $job['Salary'], 0) : '-' ?></td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>job/show/<?= (int) $job['Job_ID'] ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <?php
            $queryBase = '?q=' . urlencode($keyword) . '&location=' . urlencode($location) . '&qualification=' . urlencode($qualification);
        ?>
        <nav aria-label="Job results pages">
            <ul class="pagination">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= BASE_URL ?>job<?= $queryBase ?>&page=<?= $p ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
