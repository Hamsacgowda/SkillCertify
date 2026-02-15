
<div class="hero-section py-5 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); margin-top: -3rem;">
    <div class="container py-4">
        <h1 class="display-5 fw-bold mb-2">👋 Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</h1>
        <p class="lead opacity-75">Ready to level up your skills today?</p>
    </div>
</div>

<div class="container py-5" style="margin-top: -3rem;">
    <div class="row g-4">
        <!-- Stats/Quizzes -->
        <!-- Courses -->
        <div class="col-md-3">
            <a href="index.php?page=courses" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift" style="border-radius: 20px;">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-book text-info fa-xl"></i>
                    </div>
                    <h5 class="text-dark fw-bold">Courses</h5>
                    <p class="text-muted small mb-0">Learn new skills</p>
                </div>
            </a>
        </div>

        <!-- Quizzes -->
        <div class="col-md-3">
            <a href="index.php?page=quizzes" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift" style="border-radius: 20px;">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-lightbulb text-primary fa-xl"></i>
                    </div>
                    <h5 class="text-dark fw-bold">Quizzes</h5>
                    <p class="text-muted small mb-0">Get certified</p>
                </div>
            </a>
        </div>

        <!-- Certificates -->
        <div class="col-md-3">
            <a href="index.php?page=certificates" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift" style="border-radius: 20px;">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-award text-success fa-xl"></i>
                    </div>
                    <h5 class="text-dark fw-bold">Certificates</h5>
                    <p class="text-muted small mb-0">View earnings</p>
                </div>
            </a>
        </div>

        <!-- Payments -->
        <div class="col-md-3">
            <a href="index.php?page=payments" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 text-center h-100 hover-lift" style="border-radius: 20px;">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-history text-warning fa-xl"></i>
                    </div>
                    <h5 class="text-dark fw-bold">Payments</h5>
                    <p class="text-muted small mb-0">Track history</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Recent Quiz Attempts</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($attempts)): ?>
                        <div class="text-center py-4">
                            <img src="assets/img/empty.svg" alt="No data" style="width: 150px; opacity: 0.5;">
                            <p class="text-muted mt-3">You haven't attempted any quizzes yet.</p>
                            <a href="index.php?page=courses" class="btn btn-primary rounded-pill px-4 mt-2">Browse Courses</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Quiz</th>
                                        <th class="border-0 text-center">Score</th>
                                        <th class="border-0 text-center">Status</th>
                                        <th class="border-0 text-end">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attempts as $attempt): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($attempt['title']) ?></td>
                                            <td class="text-center"><?= $attempt['score'] ?>%</td>
                                            <td class="text-center">
                                                <?php if ($attempt['passed']): ?>
                                                    <span class="badge bg-success-subtle text-success px-3">Passed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger px-3">Failed</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end text-muted small"><?= date('d M Y', strtotime($attempt['attempted_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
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
