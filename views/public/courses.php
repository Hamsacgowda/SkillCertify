
<div class="hero-section py-5 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold mb-2">Available Certifications</h1>
        <p class="lead opacity-75">Choose a skill and get certified in minutes.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <?php if (empty($quizzes)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <p class="text-muted">No courses available at the moment. Please check back later!</p>
            </div>
        <?php else: ?>
            <?php foreach ($quizzes as $quiz): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift" style="border-radius: 20px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill small fw-bold">Online Test</span>
                                <div class="fw-bold text-success">₹<?= number_format($quiz['fee'], 0) ?></div>
                            </div>
                            <h4 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($quiz['title']) ?></h4>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(substr($quiz['description'] ?? 'Take our professional assessment to validate your expertise and earn a verified certificate.', 0, 100)) ?>...
                            </p>
                            <div class="d-flex align-items-center mt-3 pt-3 border-top">
                                <span class="text-muted small me-auto"><i class="far fa-clock me-1"></i> <?= $quiz['duration'] ?> Mins</span>
                                <a href="index.php?page=pay&id=<?= $quiz['id'] ?>" class="btn btn-primary rounded-pill px-4 btn-sm">Take Test</a>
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
