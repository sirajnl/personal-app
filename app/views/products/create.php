<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add New Product</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="products.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Products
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
        <!-- Form Container -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-plus-circle"></i> Product Information
                        </h5>
                    </div>
                            <div class="card-body">
                                <form method="POST" action="products.php?a=store">
                                    <!-- Basic Information -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="text-muted border-bottom pb-2 mb-3">Basic Information</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="product_name" class="form-label">Product Name *</label>
                                                <input type="text" class="form-control" id="product_name" name="product_name" 
                                                       value="<?= htmlspecialchars($old['product_name'] ?? '') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="product_type" class="form-label">Product Type *</label>
                                                <select class="form-select" id="product_type" name="product_type" required>
                                                    <option value="">Select Product Type</option>
                                                    <?php foreach ($productTypes as $key => $label): ?>
                                                        <option value="<?= $key ?>" <?= ($old['product_type'] ?? '') === $key ? 'selected' : '' ?>>
                                                            <?= $label ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Financial Details -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="text-muted border-bottom pb-2 mb-3">Financial Details</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="rate_per_gram" class="form-label">Rate per Gram (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="rate_per_gram" name="rate_per_gram" 
                                                       value="<?= htmlspecialchars($old['rate_per_gram'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="interest_rate" class="form-label">Interest Rate (%)</label>
                                                <input type="number" step="0.01" class="form-control" id="interest_rate" name="interest_rate" 
                                                       value="<?= htmlspecialchars($old['interest_rate'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="profit_percentage" class="form-label">Profit Percentage (%)</label>
                                                <input type="number" step="0.01" class="form-control" id="profit_percentage" name="profit_percentage" 
                                                       value="<?= htmlspecialchars($old['profit_percentage'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="processing_fee_percentage" class="form-label">Processing Fee (%)</label>
                                                <input type="number" step="0.01" class="form-control" id="processing_fee_percentage" name="processing_fee_percentage" 
                                                       value="<?= htmlspecialchars($old['processing_fee_percentage'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Duration & Limits -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="text-muted border-bottom pb-2 mb-3">Duration & Limits</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="duration_months" class="form-label">Duration (Months)</label>
                                                <input type="number" class="form-control" id="duration_months" name="duration_months" 
                                                       value="<?= htmlspecialchars($old['duration_months'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="duration_days" class="form-label">Duration (Days)</label>
                                                <input type="number" class="form-control" id="duration_days" name="duration_days" 
                                                       value="<?= htmlspecialchars($old['duration_days'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="loan_percentage" class="form-label">Loan Percentage (%)</label>
                                                <input type="number" step="0.01" class="form-control" id="loan_percentage" name="loan_percentage" 
                                                       value="<?= htmlspecialchars($old['loan_percentage'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="minimum_amount" class="form-label">Minimum Amount (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="minimum_amount" name="minimum_amount" 
                                                       value="<?= htmlspecialchars($old['minimum_amount'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="maximum_amount" class="form-label">Maximum Amount (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="maximum_amount" name="maximum_amount" 
                                                       value="<?= htmlspecialchars($old['maximum_amount'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="emi_amount" class="form-label">EMI Amount (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="emi_amount" name="emi_amount" 
                                                       value="<?= htmlspecialchars($old['emi_amount'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Additional Information -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="text-muted border-bottom pb-2 mb-3">Additional Information</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="fine_per_day" class="form-label">Fine per Day (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="fine_per_day" name="fine_per_day" 
                                                       value="<?= htmlspecialchars($old['fine_per_day'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                                                    <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="documents_required" class="form-label">Documents Required</label>
                                                <textarea class="form-control" id="documents_required" name="documents_required" rows="3" 
                                                          placeholder="List the required documents for this product..."><?= htmlspecialchars($old['documents_required'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control" id="description" name="description" rows="3" 
                                                          placeholder="Provide a detailed description of the product..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="row">
                                        <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Add Product
                                        </button>
                                        <a href="products.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </a>
                                    </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
