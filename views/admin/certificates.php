
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Issued Certificates</h2>
        <span class="badge bg-success rounded-pill px-3 py-2"><?= count($certificates) ?> Total Issued</span>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">User</th>
                        <th class="py-3">Quiz Title</th>
                        <th class="py-3">Issue Date</th>
                        <th class="px-4 py-3 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($certificates)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No certificates issued yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($certificates as $c): ?>
                            <tr>
                                <td class="px-4 py-3 fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
                                <td class="py-3"><?= htmlspecialchars($c['title']) ?></td>
                                <td class="py-3 text-muted small"><?= date('d M Y, h:i A', strtotime($c['issued_at'])) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <a href="<?= htmlspecialchars($c['certificate_path'] ?? '#') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3" target="_blank">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
