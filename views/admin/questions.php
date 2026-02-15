
<div class="container py-5">
    <div class="row">
        <!-- Add Question Form -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0 sticky-top" style="border-radius: 15px; top: 20px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h4 class="fw-bold text-primary">Add Question</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="?page=admin_store_question&id=<?= $_GET['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Question Text</label>
                            <textarea name="question" class="form-control" rows="3" required placeholder="Enter the question here..."></textarea>
                        </div>

                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Option A</label>
                                <input type="text" name="option_a" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Option B</label>
                                <input type="text" name="option_b" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Option C</label>
                                <input type="text" name="option_c" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Option D</label>
                                <input type="text" name="option_d" class="form-control">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Correct Option</label>
                            <select name="correct_option" class="form-select" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>

                        <button class="btn btn-primary w-100 rounded-pill shadow-sm">
                            <i class="fas fa-plus me-2"></i> Save Question
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Existing Questions List -->
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Existing Questions</h3>
                <span class="badge bg-primary rounded-pill"><?= count($questions) ?> Total</span>
            </div>

            <?php if (empty($questions)): ?>
                <div class="alert alert-light border shadow-sm text-center py-5" style="border-radius: 15px;">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <p class="mb-0 text-muted">No questions added yet for this quiz.</p>
                </div>
            <?php else: ?>
                <?php foreach ($questions as $index => $q): ?>
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <h5 class="fw-bold text-dark mb-0">Q<?= $index + 1 ?>: <?= htmlspecialchars($q['question_text']) ?></h5>
                                <a href="#" class="text-danger small"><i class="fas fa-trash"></i></a>
                            </div>
                            <div class="row g-2">
                                <div class="col-6 small <?= $q['correct_option'] === 'A' ? 'text-success fw-bold' : 'text-muted' ?>">A) <?= htmlspecialchars($q['option_a']) ?></div>
                                <div class="col-6 small <?= $q['correct_option'] === 'B' ? 'text-success fw-bold' : 'text-muted' ?>">B) <?= htmlspecialchars($q['option_b']) ?></div>
                                <div class="col-6 small <?= $q['correct_option'] === 'C' ? 'text-success fw-bold' : 'text-muted' ?>">C) <?= htmlspecialchars($q['option_c']) ?></div>
                                <div class="col-6 small <?= $q['correct_option'] === 'D' ? 'text-success fw-bold' : 'text-muted' ?>">D) <?= htmlspecialchars($q['option_d']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
