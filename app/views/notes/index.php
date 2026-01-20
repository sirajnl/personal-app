<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Notes & Activities</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="notes.php?a=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Note
                </a>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Notes Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-journal-text"></i> Customer Notes & Activities
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Note</th>
                                <th>Added At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($notes)): ?>
                                <?php foreach ($notes as $note): ?>
                                    <tr>
                                        <td><strong>#<?= htmlspecialchars($note['id']); ?></strong></td>
                                        <td>
                                            <div class="fw-bold text-primary">
                                                <?= htmlspecialchars($note['customer_name']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="note-content" style="max-width: 400px;">
                                                <?= nl2br(htmlspecialchars($note['note'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('M j, Y g:i A', strtotime($note['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <a href="notes.php?a=delete&id=<?= $note['id']; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               title="Delete Note"
                                               onclick="return confirm('Are you sure you want to delete this note?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-journal-text" style="font-size: 2rem;"></i>
                                            <p class="mt-2">No notes found.</p>
                                            <a href="notes.php?a=create" class="btn btn-primary btn-sm">
                                                <i class="bi bi-plus-circle"></i> Add First Note
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (!empty($notes)): ?>
                <div class="card-footer bg-light text-muted">
                    <small>Total Notes: <?= count($notes) ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
