<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Application Details</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="customer_products.php?a=edit&id=<?= $application['id'] ?>" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="customer_products.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Applications
                </a>
            </div>
        </div>

        <!-- Application Details -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-earmark-text"></i> Application #<?= htmlspecialchars($application['application_number']) ?>
                        </h5>
                    </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Customer:</strong><br>
                                    <?= htmlspecialchars($application['customer_name']) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Product:</strong><br>
                                    <?= htmlspecialchars($application['product_name']) ?>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Staff:</strong><br>
                                    <?= htmlspecialchars($application['staff_name']) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Status:</strong><br>
                                    <span class="badge bg-<?= $application['status'] === 'active' ? 'success' : ($application['status'] === 'completed' ? 'primary' : 'secondary') ?>">
                                        <?= ucfirst($application['status']) ?>
                                    </span>
                                </div>
                            </div>

                            <hr>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Amount:</strong><br>
                                    ₹<?= number_format($application['amount'], 2) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Gold Weight:</strong><br>
                                    <?= $application['gold_weight_grams'] ? $application['gold_weight_grams'] . ' grams' : 'N/A' ?>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Interest Amount:</strong><br>
                                    ₹<?= number_format($application['interest_amount'], 2) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Processing Fee:</strong><br>
                                    ₹<?= number_format($application['processing_fee'], 2) ?>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>EMI Amount:</strong><br>
                                    <?= $application['emi_amount'] ? '₹' . number_format($application['emi_amount'], 2) : 'N/A' ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Total Return Amount:</strong><br>
                                    ₹<?= number_format($application['total_return_amount'], 2) ?>
                                </div>
                            </div>

                            <hr>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Start Date:</strong><br>
                                    <?= date('d/m/Y', strtotime($application['start_date'])) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>End Date:</strong><br>
                                    <?= $application['end_date'] ? date('d/m/Y', strtotime($application['end_date'])) : 'N/A' ?>
                                </div>
                            </div>

                            <?php if (!empty($application['documents_submitted'])): ?>
                                <div class="mb-3">
                                    <strong>Documents Submitted:</strong><br>
                                    <div class="border rounded p-2 bg-light">
                                        <?= nl2br(htmlspecialchars($application['documents_submitted'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($application['notes'])): ?>
                                <div class="mb-3">
                                    <strong>Notes:</strong><br>
                                    <div class="border rounded p-2 bg-light">
                                        <?= nl2br(htmlspecialchars($application['notes'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Created:</strong><br>
                                    <?= date('d/m/Y H:i', strtotime($application['created_at'])) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Last Updated:</strong><br>
                                    <?= date('d/m/Y H:i', strtotime($application['updated_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <div class="col-lg-4">
                <div class="card bg-light">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-lightning"></i> Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="customer_products.php?a=edit&id=<?= $application['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil"></i> Edit Application
                            </a>
                            <a href="customers.php?a=edit&id=<?= $application['customer_id'] ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-person"></i> View Customer
                            </a>
                            <a href="tasks.php?a=create&customer_id=<?= $application['customer_id'] ?>" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-check2-square"></i> Add Follow-up Task
                            </a>
                            <a href="notes.php?a=create&customer_id=<?= $application['customer_id'] ?>" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-journal-text"></i> Add Note
                            </a>
                        </div>
                    </div>
                </div>

                <?php if ($application['status'] === 'active'): ?>
                    <div class="card mt-3 bg-light">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bi bi-calculator"></i> Financial Summary
                            </h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm mb-0">
                                <tr>
                                    <td>Principal Amount:</td>
                                    <td class="text-end">₹<?= number_format($application['amount'], 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Interest:</td>
                                    <td class="text-end">₹<?= number_format($application['interest_amount'], 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Processing Fee:</td>
                                    <td class="text-end">₹<?= number_format($application['processing_fee'], 2) ?></td>
                                </tr>
                                <tr class="table-success">
                                    <td><strong>Total Return:</strong></td>
                                    <td class="text-end"><strong>₹<?= number_format($application['total_return_amount'], 2) ?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
