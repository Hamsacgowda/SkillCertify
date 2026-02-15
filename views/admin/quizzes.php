
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Quiz Management</h2>
            <p class="text-muted small mb-0">Create, edit, and manage your skill assessments</p>
        </div>
        <a href="index.php?page=admin_add_quiz" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
            <i class="fas fa-plus me-2"></i> Create New Quiz
        </a>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Quiz Title</th>
                        <th class="py-3">Duration</th>
                        <th class="py-3">Enrollment Fee</th>
                        <th class="py-3">Questions</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quizzes)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No quizzes found. Start by creating one!</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($quizzes as $quiz): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($quiz['title']) ?></div>
                                    <div class="text-muted small">Updated: <?= date('d M Y', strtotime($quiz['updated_at'] ?? $quiz['created_at'] ?? 'now')) ?></div>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border px-3 rounded-pill">
                                        <i class="far fa-clock me-1 text-primary"></i> <?= $quiz['duration'] ?> Mins
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-success">₹<?= number_format($quiz['fee'], 2) ?></div>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-info-subtle text-info px-3 rounded-pill">
                                        <?= Question::countByQuiz($quiz['id']) ?> Qs
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="btn-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                        <a href="index.php?page=admin_questions&id=<?= $quiz['id'] ?>" class="btn btn-white btn-sm px-3 border-end" title="Edit Questions">
                                            <i class="fas fa-list-ul text-primary"></i>
                                        </a>
                                        <a href="index.php?page=admin_delete_quiz&id=<?= $quiz['id'] ?>" 
                                           class="btn btn-white btn-sm px-3" 
                                           onclick="return confirm('Are you sure? This will delete all questions in this quiz!')"
                                           title="Delete Quiz">
                                            <i class="fas fa-trash text-danger"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .btn-white {
        background: white;
        color: #333;
    }
    .btn-white:hover {
        background: #f8fafc;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(30, 27, 75, 0.02);
    }
</style>
