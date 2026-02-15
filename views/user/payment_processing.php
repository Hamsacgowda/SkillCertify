
<div class="container py-5">
    <div class="row justify-content-center py-5">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-lg p-5 fade-up" style="border-radius: 25px;">
                <div class="mb-4">
                    <div class="processing-icon mx-auto mb-4">
                        <i class="fas fa-clock fa-3x text-warning"></i>
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
                
                <h2 class="fw-bold text-dark mb-3">Payment Request Sent!</h2>
                <p class="text-muted mb-4 lead">
                    Your request for <strong><?= $type === 'quiz' ? 'Quiz Assessment' : 'Course Enrollment' ?></strong> has been successfully submitted to our admin team.
                </p>
                
                <div class="alert alert-warning border-0 rounded-4 p-3 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-shield-check fa-2x me-3"></i>
                        <div class="text-start">
                            <h6 class="fw-bold mb-1">Awaiting Verification</h6>
                            <p class="small mb-0">Our team usually verifies transactions within 2-4 hours. You'll be notified once access is granted.</p>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="index.php?page=<?= $type === 'quiz' ? 'quizzes' : 'courses' ?>" class="btn btn-primary btn-lg rounded-pill fw-bold py-3 shadow-sm">
                        <i class="fas fa-arrow-left me-2"></i> Return to <?= ucfirst($type) ?>s
                    </a>
                    <a href="index.php?page=dashboard" class="btn btn-outline-secondary btn-sm border-0 mt-2">
                        Go to User Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .processing-icon {
        position: relative;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .processing-icon .spinner-border {
        position: absolute;
        width: 120px;
        height: 120px;
        border-width: 0.25rem;
        opacity: 0.3;
    }
    .fade-up {
        animation: fadeUp 0.6s ease-out;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
