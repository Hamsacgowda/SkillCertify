
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg p-4" style="border-radius: 20px;">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-user-circle text-success fa-3x"></i>
                        </div>
                        <h2 class="fw-bold">User Login</h2>
                        <p class="text-muted small">Welcome back! Please enter your details.</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger border-0 small mb-4" style="border-radius: 10px;">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=login">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-0" placeholder="your@email.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-sm transition-lift">
                            Login to Dashboard
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">Don't have an account? <a href="index.php?page=register" class="text-success fw-bold text-decoration-none">Register here</a></p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php?page=admin_login" class="text-muted text-decoration-none small">
                    <i class="fas fa-user-shield me-1"></i> Admin Login
                </a>
            </div>
        </div>
    </div>
</div>
