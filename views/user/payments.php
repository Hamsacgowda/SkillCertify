
<div class="container py-5">
    <h2 class="mb-4">Payment History</h2>

    <?php if (empty($payments)): ?>
        <div class="alert alert-info border-0 shadow-sm">No payment records found.</div>
    <?php else: ?>
        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 15px;">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Transaction ID</th>
                            <th class="py-3">Quiz</th>
                            <th class="py-3 text-center">Amount</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-end">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td class="px-4 py-3 align-middle font-monospace small"><?= htmlspecialchars($p['transaction_id']) ?></td>
                                <td class="py-3 align-middle"><?= htmlspecialchars($p['title']) ?></td>
                                <td class="py-3 align-middle text-center fw-bold">₹<?= number_format($p['amount'], 2) ?></td>
                                <td class="py-3 align-middle text-center">
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success px-3">
                                        <?= strtoupper($p['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-middle text-end text-muted small">
                                    <?= date('d M Y, h:i A', strtotime($p['payment_date'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
