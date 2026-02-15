
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg overflow-hidden fade-up" style="border-radius: 20px;">
                <div class="card-body p-5 text-center">
                    <?php if ($passed): ?>
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                            <i class="fas fa-check-circle text-success fa-4x"></i>
                        </div>
                        <h1 class="fw-bold text-success mb-2">Congratulations!</h1>
                        <p class="lead text-muted mb-4">You have successfully passed the assessment for <strong><?= htmlspecialchars($quiz['title']) ?></strong>.</p>
                    <?php else: ?>
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                            <i class="fas fa-times-circle text-danger fa-4x"></i>
                        </div>
                        <h1 class="fw-bold text-danger mb-2">Assessment Failed</h1>
                        <p class="lead text-muted mb-4">You didn't reach the passing score for <strong><?= htmlspecialchars($quiz['title']) ?></strong> this time.</p>
                    <?php endif; ?>

                    <div class="bg-light rounded-4 p-4 mb-4">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Your Final Score</div>
                        <div class="display-4 fw-bold text-dark"><?= round($percentage) ?>%</div>
                        <div class="progress mt-3 mx-auto" style="height: 10px; width: 80%; max-width: 300px;">
                            <div class="progress-bar <?= $passed ? 'bg-success' : 'bg-danger' ?>" style="width: <?= $percentage ?>%"></div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <?php if ($passed): ?>
                            <a href="index.php?page=certificates" class="btn btn-primary btn-lg rounded-pill py-3 fw-bold shadow-sm transition-lift">
                                <i class="fas fa-medal me-2"></i> Claim Your Certificate
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=start_quiz&id=<?= $quiz['id'] ?>" class="btn btn-primary btn-lg rounded-pill py-3 fw-bold shadow-sm transition-lift">
                                <i class="fas fa-redo me-2"></i> Retake Assessment
                            </a>
                        <?php endif; ?>
                        
                        <a href="index.php?page=dashboard" class="btn btn-link text-decoration-none text-muted fw-bold">
                            Return to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
