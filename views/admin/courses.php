
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Course Management</h2>
            <p class="text-muted small mb-0">Create and manage your educational courses</p>
        </div>
        <a href="index.php?page=admin_add_course" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
            <i class="fas fa-plus me-2"></i> Create New Course
        </a>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Course Title</th>
                        <th class="py-3">Duration (Hours)</th>
                        <th class="py-3">Price</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($courses)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No courses found. Start by creating one!</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($course['title']) ?></div>
                                    <div class="text-muted small"><?= substr(htmlspecialchars($course['description']), 0, 50) ?>...</div>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border px-3 rounded-pill">
                                        <i class="far fa-clock me-1 text-primary"></i> <?= $course['hours'] ?> Hours
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-success">₹<?= number_format($course['price'], 2) ?></div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="index.php?page=admin_delete_course&id=<?= $course['id'] ?>" 
                                       class="btn btn-white btn-sm px-3 shadow-sm" 
                                       onclick="return confirm('Are you sure you want to delete this course?')"
                                       style="border-radius: 10px;">
                                        <i class="fas fa-trash text-danger"></i>
                                    </a>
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
