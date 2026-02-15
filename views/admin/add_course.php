
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h2 class="fw-bold text-primary mb-0">Add New Course</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="?page=admin_store_course">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Course Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., Full Stack Development" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the course content..." required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Duration (Hours)</label>
                                <input type="number" name="hours" class="form-control" placeholder="40" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Price (₹)</label>
                                <input type="number" name="price" class="form-control" placeholder="1999" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-primary w-100 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-check me-2"></i> Create Course
                            </button>
                            <a href="?page=admin_courses" class="btn btn-link w-100 mt-2 text-decoration-none text-muted small">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
