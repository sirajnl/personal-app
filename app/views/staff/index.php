<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Staff Management</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="staff.php?a=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Staff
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

        <!-- Staff List -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-badge"></i> Staff Members
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($staffList)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-person-badge" style="font-size: 2rem;"></i>
                                            <p class="mt-2">No staff members found.</p>
                                            <a href="staff.php?a=create" class="btn btn-primary btn-sm">
                                                <i class="bi bi-plus-circle"></i> Add First Staff Member
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($staffList as $staff): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($staff['id']); ?></td>
                                        <td><strong><?= htmlspecialchars($staff['name']); ?></strong></td>
                                        <td><?= htmlspecialchars($staff['role'] ?? '-'); ?></td>
                                        <td>
                                            <?php if ($staff['status'] == 1): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($staff['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="staff.php?a=edit&id=<?= $staff['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="staff.php?a=delete&id=<?= $staff['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   title="Delete"
                                                   onclick="return confirm('Are you sure you want to delete this staff member?')">
                                                    <i class="bi bi-trash"></i>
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

        <div class="alert alert-info mt-4">
            <h6><i class="bi bi-info-circle"></i> About Staff Management</h6>
            <ul class="mb-0">
                <li>Add staff members with their name and role</li>
                <li>Assign staff to applications for performance tracking</li>
                <li>View staff performance reports in the Staff Performance section</li>
            </ul>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
