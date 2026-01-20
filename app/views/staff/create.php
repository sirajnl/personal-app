<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add New Staff Member</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="staff.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Staff List
                </a>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-plus"></i> Staff Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="staff.php?a=store">
                            <div class="mb-3">
                                <label for="name" class="form-label">Staff Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($old['name'] ?? '') ?>" 
                                       placeholder="Enter staff member name" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Role / Position</label>
                                <input type="text" class="form-control" id="role" name="role" 
                                       value="<?= htmlspecialchars($old['role'] ?? '') ?>" 
                                       placeholder="e.g., Sales Executive, Manager, Agent">
                                <div class="form-text">Optional - specify the staff member's role</div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Add Staff Member
                                </button>
                                <a href="staff.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card bg-light">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-info-circle"></i> Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Staff Management:</strong></p>
                        <ul>
                            <li>Add staff members for tracking purposes</li>
                            <li>Assign staff to customer applications</li>
                            <li>Track performance by staff member</li>
                            <li>Name field is required</li>
                            <li>Role field is optional</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
