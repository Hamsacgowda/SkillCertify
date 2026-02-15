
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Payment Transactions</h2>
        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Revenue: ₹<?= number_format(Payment::totalRevenue(), 2) ?></span>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Transaction ID</th>
                        <th class="py-3">User</th>
                        <th class="py-3">Quiz</th>
                        <th class="py-3">Amount</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-end">Date</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No transactions found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td class="px-4 py-3 font-monospace small text-muted"><?= htmlspecialchars($p['transaction_id']) ?></td>
                                <td class="py-3 fw-semibold text-dark"><?= htmlspecialchars($p['name']) ?></td>
                                <td class="py-3 text-muted"><?= htmlspecialchars($p['title']) ?></td>
                                <td class="py-3 fw-bold text-primary">₹<?= number_format($p['amount'], 2) ?></td>
                                <td class="py-3 text-center">
                                    <span class="badge rounded-pill <?= $p['status'] === 'success' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' ?> px-3 border-0">
                                        <i class="fas <?= $p['status'] === 'success' ? 'fa-check-circle' : 'fa-clock' ?> me-1"></i>
                                        <?= strtoupper($p['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-end text-muted small"><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <?php if ($p['status'] !== 'success'): ?>
                                        <a href="index.php?page=admin_verify_payment&id=<?= $p['id'] ?>" 
                                           class="btn btn-success btn-sm rounded-pill px-3 shadow-sm hover-lift"
                                           onclick="return confirm('Mark this payment as verified?')">
                                            <i class="fas fa-check me-1"></i> Verify
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-light btn-sm rounded-pill px-3 text-muted border-0" disabled>
                                            <i class="fas fa-shield-halved me-1"></i> Secured
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
