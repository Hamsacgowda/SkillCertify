
<div class="container-fluid py-5" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 fade-up" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-white border-0 pt-5 text-center">
                        <div class="mb-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-shield fa-3x text-primary"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold text-dark">Admin Portal</h3>
                        <p class="text-muted small">Secure Administrator Access Only</p>
                    </div>
                    <div class="card-body p-5 pt-0">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px;">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="index.php?page=admin_login">
                            <div class="mb-4">
                                <label class="form-label text-dark fw-semibold small">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0" placeholder="admin@skillcertify.com" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-dark fw-semibold small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm fw-bold" style="border-radius: 12px; background: #1e1b4b; border: none; transition: 0.3s;">
                                Sign In to Console <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 py-3 text-center">
                        <p class="mb-0 small text-muted">Unauthorized access is strictly prohibited.</p>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="text-white opacity-75 text-decoration-none small">
                        <i class="fas fa-chevron-left me-1"></i> Back to Main Site
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fade-up {
        animation: fadeUp 0.8s ease-out forwards;
    }
    
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .btn-primary:hover {
        background: #312e81 !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2) !important;
    }
</style>
