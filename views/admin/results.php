
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Quiz Attempts</h2>
        <span class="badge bg-secondary rounded-pill px-3 py-2"><?= count($results) ?> Total Attempts</span>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">User</th>
                        <th class="py-3">Quiz</th>
                        <th class="py-3 text-center">Score</th>
                        <th class="py-3 text-center">Result</th>
                        <th class="px-4 py-3 text-end">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No quiz attempts recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td class="px-4 py-3 fw-semibold"><?= htmlspecialchars($r['name']) ?></td>
                                <td class="py-3"><?= htmlspecialchars($r['title']) ?></td>
                                <td class="py-3 text-center">
                                    <div class="fw-bold"><?= $r['score'] ?>%</div>
                                    <div class="progress mt-1" style="height: 4px; width: 60px; margin: 0 auto;">
                                        <div class="progress-bar <?= $r['passed'] ? 'bg-success' : 'bg-danger' ?>" style="width: <?= $r['score'] ?>%"></div>
                                    </div>
                                </td>
                                <td class="py-3 text-center">
                                    <?php if ($r['passed']): ?>
                                        <span class="badge bg-success-subtle text-success px-3 rounded-pill border border-success">PASSED</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger px-3 rounded-pill border border-danger">FAILED</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-end text-muted small"><?= date('d M Y, h:i A', strtotime($r['attempted_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
