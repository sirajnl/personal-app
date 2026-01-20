<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">
                <i class="bi bi-eye"></i> View Product
            </h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="products.php" class="btn btn-sm btn-secondary me-2">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
                <a href="products.php?a=edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil"></i> Edit Product
                </a>
            </div>
        </div>

        <!-- Product Details Card -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-box"></i> <?= htmlspecialchars($product['product_name']) ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Product ID</label>
                                <p class="fw-bold">#<?= $product['id'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Product Type</label>
                                <p>
                                    <span class="badge bg-info text-dark">
                                        <?= $productTypes[$product['product_type']] ?? $product['product_type'] ?>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Status</label>
                                <p>
                                    <span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($product['status']) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Created At</label>
                                <p class="fw-bold"><?= date('d M Y, h:i A', strtotime($product['created_at'])) ?></p>
                            </div>
                        </div>

                        <?php if ($product['description']): ?>
                            <div class="mb-3">
                                <label class="text-muted small">Description</label>
                                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Financial Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-currency-rupee"></i> Financial Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php if ($product['rate_per_gram']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Rate per Gram</label>
                                    <p class="fw-bold text-success fs-5">₹<?= number_format($product['rate_per_gram'], 2) ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['interest_rate']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Interest Rate</label>
                                    <p class="fw-bold text-warning fs-5"><?= $product['interest_rate'] ?>%</p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['profit_percentage']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Profit Percentage</label>
                                    <p class="fw-bold text-success fs-5"><?= $product['profit_percentage'] ?>%</p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['processing_fee_percentage']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Processing Fee</label>
                                    <p class="fw-bold"><?= $product['processing_fee_percentage'] ?>%</p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['loan_percentage']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Loan Percentage</label>
                                    <p class="fw-bold"><?= $product['loan_percentage'] ?>%</p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['emi_amount']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">EMI Amount</label>
                                    <p class="fw-bold">₹<?= number_format($product['emi_amount'], 2) ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['fine_per_day']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Fine per Day</label>
                                    <p class="fw-bold text-danger">₹<?= number_format($product['fine_per_day'], 2) ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['minimum_amount']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Minimum Amount</label>
                                    <p class="fw-bold">₹<?= number_format($product['minimum_amount'], 2) ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($product['maximum_amount']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small">Maximum Amount</label>
                                    <p class="fw-bold">₹<?= number_format($product['maximum_amount'], 2) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Duration Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar"></i> Duration
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($product['duration_months']): ?>
                            <div class="mb-3">
                                <label class="text-muted small">Duration (Months)</label>
                                <p class="fw-bold">
                                    <span class="badge bg-secondary fs-6"><?= $product['duration_months'] ?> months</span>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($product['duration_days']): ?>
                            <div class="mb-3">
                                <label class="text-muted small">Duration (Days)</label>
                                <p class="fw-bold">
                                    <span class="badge bg-secondary fs-6"><?= $product['duration_days'] ?> days</span>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if (!$product['duration_months'] && !$product['duration_days']): ?>
                            <p class="text-muted">Flexible duration</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Documents Required -->
                <?php if ($product['documents_required']): ?>
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-file-text"></i> Documents Required
                            </h5>
                        </div>
                        <div class="card-body">
                            <p><?= nl2br(htmlspecialchars($product['documents_required'])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-gear"></i> Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="products.php?a=edit&id=<?= $product['id'] ?>" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Product
                            </a>
                            <a href="products.php?a=delete&id=<?= $product['id'] ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="bi bi-trash"></i> Delete Product
                            </a>
                            <a href="products.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
