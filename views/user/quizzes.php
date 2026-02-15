
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Available Skill Assessments</h2>
        <p class="text-muted">Take a quiz to earn your professional certification</p>
    </div>

    <div class="row g-4">
        <?php if (isset($_GET['status']) && $_GET['status'] === 'pending'): ?>
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-clock me-2"></i> <strong>Payment Processing!</strong> Your payment is being verified by the admin. You'll be able to start the quiz once it's approved.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'payment_required'): ?>
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <strong>Access Denied!</strong> You need a verified payment to attempt this assessment.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($quizzes)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <p class="text-muted">No quizzes available yet. Check back later!</p>
            </div>
        <?php else: ?>
            <?php foreach ($quizzes as $quiz): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                    <i class="far fa-clock me-1"></i> <?= $quiz['duration'] ?> Mins
                                </span>
                                <h4 class="fw-bold text-primary mb-0">₹<?= number_format($quiz['fee'], 0) ?></h4>
                            </div>
                            <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($quiz['title']) ?></h5>
                            <p class="text-muted small mb-4"><?= htmlspecialchars($quiz['description'] ?? '') ?></p>
                            
                            <div class="mt-auto">
                                <?php if ($quiz['payment_status'] === 'success'): ?>
                                    <a href="index.php?page=start_quiz&id=<?= $quiz['id'] ?>" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                                        <i class="fas fa-play me-2"></i> Start Assessment
                                    </a>
                                <?php elseif ($quiz['payment_status'] === 'pending'): ?>
                                    <button class="btn btn-warning w-100 rounded-pill py-2 fw-bold shadow-sm text-dark" disabled title="Awaiting Admin Approval">
                                        <i class="fas fa-spinner fa-spin me-2"></i> Pending...
                                    </button>
                                <?php else: ?>
                                    <a href="index.php?page=pay&id=<?= $quiz['id'] ?>" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                                        <i class="fas fa-shopping-cart me-2"></i> Buy Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
</style>
