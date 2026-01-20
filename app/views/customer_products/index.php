<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Customer Applications</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="customer_products.php?a=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> New Application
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

        <!-- Statistics Cards -->
        <?php if (!empty($stats)): ?>
            <div class="row mb-4">
                <?php foreach ($stats as $stat): ?>
                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?= ucwords(str_replace('_', ' ', $stat['product_type'])) ?></h5>
                                <p class="card-text">
                                    <strong><?= $stat['count'] ?></strong> applications<br>
                                    <strong>₹<?= number_format($stat['total_amount'], 2) ?></strong> total amount
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Applications Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-file-earmark-text"></i> Customer Applications
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>App. No.</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Gold Weight</th>
                                <th>Interest</th>
                                <th>Return Amount</th>
                                <th>Staff</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                                            <p class="mt-2">No applications found.</p>
                                            <a href="customer_products.php?a=create" class="btn btn-primary btn-sm">
                                                <i class="bi bi-plus-circle"></i> Create First Application
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($app['application_number']) ?></strong></td>
                                        <td><?= htmlspecialchars($app['product_name']) ?></td>
                                        <td><strong>₹<?= number_format($app['amount'], 2) ?></strong></td>
                                        <td><?= $app['gold_weight_grams'] ? $app['gold_weight_grams'] . 'g' : '-' ?></td>
                                        <td>₹<?= number_format($app['interest_amount'], 2) ?></td>
                                        <td><strong>₹<?= number_format($app['total_return_amount'], 2) ?></strong></td>
                                        <td><?= htmlspecialchars($app['staff_name']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $app['status'] === 'active' ? 'success' : ($app['status'] === 'completed' ? 'primary' : 'secondary') ?>">
                                                <?= ucfirst($app['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('M j, Y', strtotime($app['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="customer_products.php?a=viewApplication&id=<?= $app['id'] ?>" 
                                                   class="btn btn-sm btn-outline-info" title="View Application">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="customer_products.php?a=edit&id=<?= $app['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Edit Application">
                                                    <i class="bi bi-pencil"></i>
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
            <?php if (!empty($applications)): ?>
                <div class="card-footer bg-light text-muted">
                    <small>Total Applications: <?= count($applications) ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
