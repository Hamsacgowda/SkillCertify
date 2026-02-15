
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg overflow-hidden fade-up" style="border-radius: 20px;">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="fw-bold mb-0">Secure Checkout</h4>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($item['title']) ?></h6>
                            <p class="text-muted small mb-0"><?= $type === 'quiz' ? 'Professional Assessment Fee' : 'Course Enrollment Fee' ?></p>
                        </div>
                        <div class="h4 fw-bold text-primary mb-0">₹<?= number_format($type === 'quiz' ? $item['fee'] : $item['price'], 2) ?></div>
                    </div>

                    <?php if (isset($_GET['error']) && $_GET['error'] === 'missing_id'): ?>
                        <div class="alert alert-danger border-0 small mb-4 py-2">
                            <i class="fas fa-exclamation-circle me-1"></i> Transaction ID is required to process request.
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=process_payment">
                        <?php if ($type === 'quiz'): ?>
                            <input type="hidden" name="quiz_id" value="<?= $item['id'] ?>">
                        <?php else: ?>
                            <input type="hidden" name="course_id" value="<?= $item['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Payment Instructions</label>
                            <div class="bg-light p-3 rounded-3 border-start border-4 border-primary mb-3">
                                <p class="small mb-2 text-dark">Please transfer the amount to the following UPI/Bank account:</p>
                                <div class="d-flex justify-content-between align-items-center bg-white p-2 rounded border border-dashed">
                                    <span class="fw-bold text-primary">pay@skillcertify</span>
                                    <button type="button" class="btn btn-sm btn-link text-decoration-none p-0" onclick="navigator.clipboard.writeText('pay@skillcertify'); alert('UPI ID Copied!')">
                                        <i class="far fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            
                            <label for="transaction_id" class="form-label small fw-bold">Enter Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control rounded-3 py-2" placeholder="e.g. 123456789012" required>
                            <div class="form-text small mt-1">Found in your payment app (GPay, PhonePe, Paytm, etc.)</div>
                        </div>

                        <div class="alert alert-warning border-0 small mb-4">
                            <i class="fas fa-shield-check me-2"></i> Your access will be granted after manual verification of this ID.
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm transition-lift">
                            Pay ₹<?= number_format($type === 'quiz' ? $item['fee'] : $item['price'], 0) ?> & Request Access
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-light py-3 text-center border-0">
                    <div class="small text-muted mb-0">
                        <i class="fas fa-shield-alt me-1"></i> Encrypted Transaction
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php?page=courses" class="text-muted text-decoration-none small">
                    <i class="fas fa-arrow-left me-1"></i> Cancel and return
                </a>
            </div>
        </div>
    </div>
</div>
