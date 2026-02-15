
<div class="container py-5">
    <h2 class="mb-4">My Certificates</h2>

    <?php if (empty($certificates)): ?>
        <div class="alert alert-info">You haven't earned any certificates yet.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($certificates as $c): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($c['title']) ?></h5>
                            <small class="text-muted">Issued on: <?= date('d M Y', strtotime($c['issued_at'])) ?></small>
                        </div>
                        <a href="<?= htmlspecialchars($c['certificate_path'] ?? '#') ?>" class="btn btn-primary" target="_blank">
                            <i class="fas fa-download me-2"></i> Download
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
