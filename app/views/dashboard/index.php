<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                </div>

        <!-- Top Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Customers</h6>
                        <h3><?= (int)$totalCustomers; ?></h3>
                        <a href="customers.php" class="small">View all customers</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Pending Tasks</h6>
                        <h3><?= (int)$pendingTasks; ?></h3>
                        <a href="tasks.php" class="small">View all tasks</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Active Applications</h6>
                        <h3><?= (int)$totalApplications; ?></h3>
                        <a href="customer_products.php" class="small">View applications</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-danger">
                    <div class="card-body">
                        <h6 class="text-danger">Overdue Tasks</h6>
                        <h3 class="text-danger"><?= (int)$overdueTasks; ?></h3>
                        <a href="tasks.php" class="small text-danger">View overdue</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="text-warning">Today's Tasks</h6>
                        <h3 class="text-warning"><?= (int)$todayTasksCount; ?></h3>
                        <a href="tasks.php" class="small text-warning">View today's</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="text-info">Upcoming Tasks (7 days)</h6>
                        <h3 class="text-info"><?= (int)$upcomingTasks; ?></h3>
                        <a href="tasks.php" class="small text-info">View upcoming</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Total Portfolio Value</h6>
                        <h3>₹<?= number_format($totalAmount, 2); ?></h3>
                        <small>Active applications</small>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mb-3">
                <div class="card">
                    <div class="card-header">
                        Product Portfolio Breakdown
                    </div>
                    <div class="card-body">
                        <?php if (!empty($productStats)): ?>
                            <div class="row">
                                <?php foreach ($productStats as $stat): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="border rounded p-2">
                                            <strong><?= ucwords(str_replace('_', ' ', $stat['product_type'])) ?></strong><br>
                                            <small><?= $stat['count'] ?> applications - ₹<?= number_format($stat['total_amount'], 2) ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No active applications found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Follow-ups -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Today's Follow-ups
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Title</th>
                                        <th>Follow-up Date</th>
                                        <th>Status</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($todayTasks)): ?>
                                        <?php foreach ($todayTasks as $task): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($task['id']); ?></td>
                                                <td><?= htmlspecialchars($task['customer_name']); ?></td>
                                                <td><?= htmlspecialchars($task['title']); ?></td>
                                                <td><?= htmlspecialchars($task['followup_date']); ?></td>
                                                <td><?= htmlspecialchars(ucfirst($task['status'])); ?></td>
                                                <td>
                                                    <a href="tasks.php?a=edit&id=<?= $task['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center p-3">No follow-ups scheduled for today.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-header">
                        Recent Applications
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>App. No.</th>
                                        <th>Customer</th>
                                        <th>Product</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentApplications)): ?>
                                        <?php foreach ($recentApplications as $app): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($app['application_number']); ?></td>
                                                <td><?= htmlspecialchars($app['customer_name']); ?></td>
                                                <td><?= htmlspecialchars($app['product_name']); ?></td>
                                                <td>₹<?= number_format($app['amount'], 2); ?></td>
                                                <td><?= date('d/m/Y', strtotime($app['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center p-3">No applications found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Customers -->
        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-header">
                        Recent Customers
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Company</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentCustomers)): ?>
                                        <?php foreach ($recentCustomers as $cust): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($cust['name']); ?></td>
                                                <td><?= htmlspecialchars($cust['email']); ?></td>
                                                <td><?= htmlspecialchars($cust['phone']); ?></td>
                                                <td><?= htmlspecialchars($cust['company_name']); ?></td>
                                                <td><?= date('d/m/Y', strtotime($cust['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center p-3">No customers found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
