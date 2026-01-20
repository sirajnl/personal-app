<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add Note / Activity</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="notes.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Notes
                </a>
            </div>
        </div>

        <!-- Form Container -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-journal-text"></i> Note Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="notes.php?a=store">
                            <div class="mb-4">
                                <label class="form-label">Customer *</label>
                                <select name="customer_id" class="form-select" required>
                                    <option value="">Select Customer</option>
                                    <?php foreach ($customers as $cust): ?>
                                        <option value="<?= $cust['id']; ?>">
                                            <?= htmlspecialchars($cust['name']); ?>
                                            <?php if ($cust['email']): ?>
                                                - <?= htmlspecialchars($cust['email']); ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Select the customer this note relates to</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Note / Activity *</label>
                                <textarea name="note" class="form-control" rows="6" required 
                                          placeholder="Enter your note or activity details here..."></textarea>
                                <div class="form-text">Describe the interaction, follow-up, or important information about this customer</div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Save Note
                                </button>
                                <a href="notes.php" class="btn btn-secondary">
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
                            <i class="bi bi-info-circle"></i> Tips
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Record customer interactions
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Track follow-up activities
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Note important preferences
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check text-success me-2"></i>
                                Document meeting outcomes
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
