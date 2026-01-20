<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Financial Products</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="products.php?a=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Product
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

        <!-- Products Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-box"></i> Product Catalog
                </h5>
            </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Product Name</th>
                                        <th>Type</th>
                                        <th>Rate/Gram</th>
                                        <th>Interest %</th>
                                        <th>Profit %</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($products)): ?>
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="bi bi-box-open" style="font-size: 2rem;"></i>
                                                    <p class="mt-2">No products found.</p>
                                                    <a href="products.php?a=create" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-plus-circle"></i> Add First Product
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($products as $product): ?>
                                            <tr>
                                                <td><strong>#<?= $product['id'] ?></strong></td>
                                                <td>
                                                    <div class="fw-bold"><?= htmlspecialchars($product['product_name']) ?></div>
                                                    <?php if ($product['description']): ?>
                                                        <small class="text-muted"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info text-dark">
                                                        <?= $productTypes[$product['product_type']] ?? $product['product_type'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($product['rate_per_gram']): ?>
                                                        <span class="fw-bold text-success">₹<?= number_format($product['rate_per_gram'], 2) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($product['interest_rate']): ?>
                                                        <span class="badge bg-warning text-dark"><?= $product['interest_rate'] ?>%</span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($product['profit_percentage']): ?>
                                                        <span class="badge bg-success"><?= $product['profit_percentage'] ?>%</span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($product['duration_months']): ?>
                                                        <span class="badge bg-secondary"><?= $product['duration_months'] ?> months</span>
                                                    <?php elseif ($product['duration_days']): ?>
                                                        <span class="badge bg-secondary"><?= $product['duration_days'] ?> days</span>
                                                    <?php else: ?>
                                                        <span class="text-muted">Flexible</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?>">
                                                        <?= ucfirst($product['status']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="products.php?a=view&id=<?= $product['id'] ?>" 
                                                           class="btn btn-sm btn-outline-info" 
                                                           title="View Product">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="products.php?a=edit&id=<?= $product['id'] ?>" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="Edit Product">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="products.php?a=delete&id=<?= $product['id'] ?>" 
                                                           class="btn btn-sm btn-outline-danger"
                                                           title="Delete Product"
                                                           onclick="return confirm('Are you sure you want to delete this product?')">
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
                    <?php if (!empty($products)): ?>
                        <div class="card-footer bg-light text-muted">
                            <small>Total Products: <?= count($products) ?></small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
