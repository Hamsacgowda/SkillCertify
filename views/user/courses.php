
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Explore Our Courses</h2>
        <p class="text-muted">Enhance your skills with our certified educational programs</p>
    </div>

    <div class="row g-4">
        <?php if (isset($_GET['status']) && $_GET['status'] === 'pending'): ?>
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-clock me-2"></i> <strong>Enrollment Requested!</strong> Your course payment is being verified. You'll get access once approved.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($courses)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No courses available at the moment. Check back soon!</p>
            </div>
        <?php else: ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                    <i class="far fa-clock me-1"></i> <?= $course['hours'] ?> Hours
                                </span>
                                <h4 class="fw-bold text-success mb-0">₹<?= number_format($course['price'], 0) ?></h4>
                            </div>
                            <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($course['title']) ?></h5>
                            <p class="text-muted small mb-4"><?= htmlspecialchars($course['description']) ?></p>
                            
                            <div class="mt-auto">
                                <?php if ($course['payment_status'] === 'success'): ?>
                                    <button class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm" disabled>
                                        <i class="fas fa-check-circle me-2"></i> Access Granted
                                    </button>
                                <?php elseif ($course['payment_status'] === 'pending'): ?>
                                    <button class="btn btn-warning w-100 rounded-pill py-2 fw-bold shadow-sm text-dark" disabled>
                                        <i class="fas fa-spinner fa-spin me-2"></i> Pending...
                                    </button>
                                <?php else: ?>
                                    <a href="index.php?page=pay&course_id=<?= $course['id'] ?>" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                                        Enroll Now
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
