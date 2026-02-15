
<div class="container py-5">
    <div class="row row-cols-1 row-cols-md-5 g-3 mb-5 fade-up">
        <div class="col">
            <a href="index.php?page=admin_users" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-users text-primary"></i>
                    </div>
                    <h5 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Total Users</h5>
                    <h4 class="fw-bold text-dark mb-0"><?= number_format($totalUsers) ?></h4>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="index.php?page=admin_courses" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift">
                    <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-book text-info"></i>
                    </div>
                    <h5 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Total Courses</h5>
                    <h4 class="fw-bold text-dark mb-0"><?= number_format($totalCourses ?? 0) ?></h4>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="index.php?page=admin_quizzes" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift">
                    <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-clipboard-list text-success"></i>
                    </div>
                    <h5 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Total Quizzes</h5>
                    <h4 class="fw-bold text-dark mb-0"><?= number_format($totalQuizzes) ?></h4>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="index.php?page=admin_results" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-user-graduate text-warning"></i>
                    </div>
                    <h5 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Total Attempts</h5>
                    <h4 class="fw-bold text-dark mb-0"><?= number_format($totalAttempts) ?></h4>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="index.php?page=admin_payments" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-indian-rupee-sign text-danger"></i>
                    </div>
                    <h5 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Total Revenue</h5>
                    <h4 class="fw-bold text-dark mb-0">₹<?= number_format($totalRevenue ?? 0, 0) ?></h4>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Quick Management</h5>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="index.php?page=admin_add_quiz" class="btn btn-outline-primary w-100 py-3 rounded-3 text-start px-4">
                            <i class="fas fa-plus-circle me-3"></i> Create New Quiz Assessment
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_courses" class="btn btn-outline-info w-100 py-3 rounded-3 text-start px-4">
                            <i class="fas fa-book me-3"></i> Manage Educational Courses
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_certificates" class="btn btn-outline-primary w-100 py-3 rounded-3 text-start px-4">
                            <i class="fas fa-certificate me-3"></i> Review Issued Certificates
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_users" class="btn btn-outline-primary w-100 py-3 rounded-3 text-start px-4">
                            <i class="fas fa-user-edit me-3"></i> User Access Control
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=logout" class="btn btn-outline-danger w-100 py-3 rounded-3 text-start px-4">
                            <i class="fas fa-sign-out-alt me-3"></i> Secure Portal Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4">System Notifications</h5>
                <div class="alert bg-success bg-opacity-10 border-0 text-success small mb-3">
                    <i class="fas fa-info-circle me-2"></i> All systems are running smoothly.
                </div>
                <div class="alert bg-primary bg-opacity-10 border-0 text-primary small mb-0">
                    <i class="fas fa-star me-2"></i> 5 new users registered today!
                </div>
            </div>
        </div>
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
