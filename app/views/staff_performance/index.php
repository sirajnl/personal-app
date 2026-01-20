<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Staff Performance</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <form method="GET" class="d-flex me-2">
                    <select name="month" class="form-select form-select-sm me-2">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <select name="year" class="form-select form-select-sm me-2">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                </form>
                <a href="staff_performance.php?a=refresh&month=<?= $month ?>&year=<?= $year ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Data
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

        <h3>Performance for <?= date('F Y', mktime(0, 0, 0, $month, 1, $year)) ?></h3>

        <div class="alert alert-info">
            <h6><i class="bi bi-info-circle"></i> How Staff Performance Works</h6>
            <ul class="mb-0">
                <li>Performance is automatically calculated when applications are created</li>
                <li>Click "Refresh Data" to manually recalculate performance for all staff members</li>
                <li>Performance is tracked by month and year</li>
                <li>Each staff member is assigned to applications when they are created</li>
            </ul>
        </div>

                <!-- Top Performers -->
            <?php if (!empty($topPerformers)): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h4>Top Performers</h4>
                        <div class="row">
                            <?php foreach (array_slice($topPerformers, 0, 3) as $index => $performer): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card border-<?= $index === 0 ? 'warning' : ($index === 1 ? 'secondary' : 'success') ?>">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">
                                                <?php if ($index === 0): ?>
                                                    🥇 1st Place
                                                <?php elseif ($index === 1): ?>
                                                    🥈 2nd Place
                                                <?php else: ?>
                                                    🥉 3rd Place
                                                <?php endif; ?>
                                            </h5>
                                            <h6><?= htmlspecialchars($performer['staff_name']) ?></h6>
                                            <p class="card-text">
                                                <strong>₹<?= number_format($performer['total_amount'], 2) ?></strong><br>
                                                <small><?= $performer['total_applications'] ?> applications</small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Detailed Performance Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up"></i> Detailed Performance Report
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Staff Name</th>
                                    <th>FD Count</th>
                                    <th>FD Amount</th>
                                    <th>GD Count</th>
                                    <th>GD Amount</th>
                                    <th>Mini Invest Count</th>
                                    <th>Mini Invest Amount</th>
                                    <th>Gold Loan Count</th>
                                    <th>Gold Loan Amount</th>
                                    <th>Business Loan Count</th>
                                    <th>Business Loan Amount</th>
                                    <th>Total Applications</th>
                                    <th>Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($allPerformance)): ?>
                                    <tr>
                                        <td colspan="13" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-graph-up" style="font-size: 2rem;"></i>
                                                <p class="mt-2">No performance data found for this period.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($allPerformance as $performance): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($performance['staff_name']) ?></strong></td>
                                            <td><?= $performance['fd_count'] ?></td>
                                            <td>₹<?= number_format($performance['fd_amount'], 2) ?></td>
                                            <td><?= $performance['gd_count'] ?></td>
                                            <td>₹<?= number_format($performance['gd_amount'], 2) ?></td>
                                            <td><?= $performance['mini_invest_count'] ?></td>
                                            <td>₹<?= number_format($performance['mini_invest_amount'], 2) ?></td>
                                            <td><?= $performance['gold_loan_count'] ?></td>
                                            <td>₹<?= number_format($performance['gold_loan_amount'], 2) ?></td>
                                            <td><?= $performance['business_loan_count'] ?></td>
                                            <td>₹<?= number_format($performance['business_loan_amount'], 2) ?></td>
                                            <td><strong><?= $performance['total_applications'] ?></strong></td>
                                            <td><strong>₹<?= number_format($performance['total_amount'], 2) ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-4 bg-light">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle"></i> Legend
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li><strong>FD:</strong> Fixed Deposit</li>
                                <li><strong>GD:</strong> Gold Deposit</li>
                                <li><strong>Mini Invest:</strong> Mini Investment</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li><strong>Gold Loan:</strong> All types of gold loans (Standard, Karshika Vaipa, Fixed)</li>
                                <li><strong>Business Loan:</strong> Business loans</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
