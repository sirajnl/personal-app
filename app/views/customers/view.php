<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Customer Details</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="customers.php?a=edit&id=<?= $customer['id'] ?>" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-pencil"></i> Edit Customer
                </a>
                <a href="customers.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Customer Information Card -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-circle"></i> Customer Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th width="40%">Customer ID:</th>
                                    <td><strong><?= htmlspecialchars($customer['id']) ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Customer Code:</th>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($customer['customer_code'] ?? 'N/A') ?></span></td>
                                </tr>
                                <tr>
                                    <th>Name:</th>
                                    <td><strong><?= htmlspecialchars($customer['name']) ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($customer['email']) ?>">
                                            <?= htmlspecialchars($customer['email']) ?>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>
                                        <a href="tel:<?= htmlspecialchars($customer['phone']) ?>">
                                            <i class="bi bi-telephone"></i> <?= htmlspecialchars($customer['phone']) ?>
                                        </a>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $customer['phone']) ?>" 
                                           class="btn btn-sm btn-success ms-2" 
                                           target="_blank"
                                           title="Send WhatsApp Message">
                                            <i class="bi bi-whatsapp"></i> WhatsApp
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Role:</th>
                                    <td><?= htmlspecialchars($customer['role'] ?? 'Customer') ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?= nl2br(htmlspecialchars($customer['address'] ?? 'N/A')) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Status & Follow-up Card -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-flag"></i> Status & Follow-up
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th width="40%">Lead Status:</th>
                                    <td>
                                        <?php
                                        $leadStatusClass = 'secondary';
                                        $leadStatusText = ucfirst($customer['lead_status'] ?? 'warm');
                                        switch ($customer['lead_status'] ?? 'warm') {
                                            case 'hot': $leadStatusClass = 'danger'; break;
                                            case 'warm': $leadStatusClass = 'warning'; break;
                                            case 'cool': $leadStatusClass = 'info'; break;
                                            case 'busy': $leadStatusClass = 'primary'; break;
                                            case 'closed': $leadStatusClass = 'dark'; break;
                                            case 'appointment': $leadStatusClass = 'success'; break;
                                        }
                                        ?>
                                        <span class="badge bg-<?= $leadStatusClass ?>"><?= $leadStatusText ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>User Status:</th>
                                    <td>
                                        <?php
                                        $statusClass = $customer['user_status'] === 'active' ? 'success' : 'danger';
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($customer['user_status']) ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Next Follow-up:</th>
                                    <td>
                                        <?php if (!empty($customer['next_followup_date'])): ?>
                                            <?php 
                                            $followupDate = new DateTime($customer['next_followup_date']);
                                            $today = new DateTime();
                                            $isOverdue = $followupDate < $today;
                                            $isToday = $followupDate->format('Y-m-d') === $today->format('Y-m-d');
                                            $badgeClass = $isOverdue ? 'danger' : ($isToday ? 'warning' : 'info');
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>">
                                                <?= $followupDate->format('F j, Y') ?>
                                                <?php if ($isOverdue): ?>
                                                    (Overdue)
                                                <?php elseif ($isToday): ?>
                                                    (Today)
                                                <?php endif; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">No follow-up scheduled</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Follow-up Notes:</th>
                                    <td>
                                        <?php if (!empty($customer['followup_notes'])): ?>
                                            <div class="alert alert-light mb-0">
                                                <?= nl2br(htmlspecialchars($customer['followup_notes'])) ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">No notes</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At:</th>
                                    <td>
                                        <i class="bi bi-calendar"></i> 
                                        <?= date('F j, Y, g:i a', strtotime($customer['created_at'])) ?>
                                    </td>
                                </tr>
                                <?php if (!empty($customer['updated_at'])): ?>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>
                                        <i class="bi bi-clock-history"></i> 
                                        <?= date('F j, Y, g:i a', strtotime($customer['updated_at'])) ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Quick Actions</h6>
                        <div class="d-flex gap-2">
                            <a href="customers.php?a=edit&id=<?= $customer['id'] ?>" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Customer
                            </a>
                            <a href="customers.php?a=delete&id=<?= $customer['id'] ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Are you sure you want to delete this customer?');">
                                <i class="bi bi-trash"></i> Delete Customer
                            </a>
                            <a href="customers.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
