<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Customers List</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="customers.php?a=followups" class="btn btn-sm btn-info me-2">
                    <i class="bi bi-calendar-check"></i> Follow-ups
                </a>
                <a href="customers.php?a=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Customer
                </a>
            </div>
        </div>
        <!-- Alerts -->
        <?php if ($successMsg): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filter Section -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="customers.php" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="filter_lead_status" class="form-label">Lead Status</label>
                            <select class="form-select" id="filter_lead_status" name="lead_status" onchange="document.getElementById('filterForm').submit()">
                                <option value="">All Lead Status</option>
                                <option value="new" <?= ($_GET['lead_status'] ?? '') === 'new' ? 'selected' : '' ?>>New</option>
                                <option value="hot" <?= ($_GET['lead_status'] ?? '') === 'hot' ? 'selected' : '' ?>>Hot</option>
                                <option value="warm" <?= ($_GET['lead_status'] ?? '') === 'warm' ? 'selected' : '' ?>>Warm</option>
                                <option value="cool" <?= ($_GET['lead_status'] ?? '') === 'cool' ? 'selected' : '' ?>>Cool</option>
                                <option value="busy" <?= ($_GET['lead_status'] ?? '') === 'busy' ? 'selected' : '' ?>>Busy</option>
                                <option value="appointment" <?= ($_GET['lead_status'] ?? '') === 'appointment' ? 'selected' : '' ?>>Appointment</option>
                                <option value="closed" <?= ($_GET['lead_status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_user_status" class="form-label">User Status</label>
                            <select class="form-select" id="filter_user_status" name="user_status" onchange="document.getElementById('filterForm').submit()">
                                <option value="">All User Status</option>
                                <option value="active" <?= ($_GET['user_status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($_GET['user_status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="filter_search" name="search" 
                                   placeholder="Name, Phone, Email..." 
                                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label d-block">&nbsp;</label>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="customers.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Status Legend -->
        <div class="card shadow-sm mb-3">
            <div class="card-body py-2">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <strong class="me-2">Lead Status Legend:</strong>
                    <span class="badge bg-primary">New</span>
                    <span class="badge bg-danger">Hot</span>
                    <span class="badge bg-warning text-dark">Warm</span>
                    <span class="badge bg-info">Cool</span>
                    <span class="badge bg-secondary">Busy</span>
                    <span class="badge bg-success">Appointment</span>
                    <span class="badge bg-dark">Closed</span>
                    <span class="mx-3">|</span>
                    <strong class="me-2">User Status:</strong>
                    <span class="badge bg-success">Active</span>
                    <span class="badge bg-danger">Inactive</span>
                </div>
            </div>
        </div>

        <!-- Customers Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people"></i> Customer Directory
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Lead Status</th>
                                <th>Created</th>
                                <th>Next Follow-up</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
          <tbody>
            <?php if (count($users) > 0): ?>
              <?php foreach ($users as $user): ?>
                <tr>
                  <td><?= htmlspecialchars($user['id']) ?></td>
                  <td>
                    <strong><?= htmlspecialchars($user['name']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                  </td>
                  <td><?= htmlspecialchars($user['phone']) ?></td>
                  <td>
                    <?php
                      $statusClass = 'secondary';
                      $statusText = ucfirst($user['status'] ?? 'active');
                      switch ($user['status'] ?? 'active') {
                        case 'active': $statusClass = 'success'; break;
                        case 'potential': $statusClass = 'info'; break;
                        case 'vip': $statusClass = 'warning text-dark'; break;
                        case 'inactive': $statusClass = 'secondary'; break;
                        case 'blocked': $statusClass = 'danger'; break;
                      }
                    ?>
                    <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                  </td>
                  <td>
                    <?php
                      $leadStatusClass = 'secondary';
                      $leadStatusText = ucfirst($user['lead_status'] ?? 'new');
                      switch ($user['lead_status'] ?? 'new') {
                        case 'new': $leadStatusClass = 'primary'; break;
                        case 'hot': $leadStatusClass = 'danger'; break;
                        case 'warm': $leadStatusClass = 'warning text-dark'; break;
                        case 'cool': $leadStatusClass = 'info'; break;
                        case 'busy': $leadStatusClass = 'secondary'; break;
                        case 'closed': $leadStatusClass = 'dark'; break;
                        case 'appointment': $leadStatusClass = 'success'; break;
                      }
                    ?>
                    <span class="badge bg-<?= $leadStatusClass ?>"><?= $leadStatusText ?></span>
                  </td>
                  <td>
                    <small class="text-muted">
                      <?= date('d/m/Y', strtotime($user['created_at'])) ?><br>
                      <?= date('h:i A', strtotime($user['created_at'])) ?>
                    </small>
                  </td>
                  <td>
                    <?php if (!empty($user['next_followup_date'])): ?>
                      <?php 
                        $followupDate = new DateTime($user['next_followup_date']);
                        $today = new DateTime();
                        $diff = $today->diff($followupDate);
                        $isOverdue = $followupDate < $today;
                        $isToday = $followupDate->format('Y-m-d') === $today->format('Y-m-d');
                        $badgeClass = $isOverdue ? 'danger' : ($isToday ? 'warning' : 'info');
                      ?>
                      <span class="badge bg-<?= $badgeClass ?>" title="<?= htmlspecialchars($user['followup_notes'] ?? '') ?>">
                        <?= $followupDate->format('M j, Y') ?>
                        <?php if ($isOverdue): ?>
                          (Overdue)
                        <?php elseif ($isToday): ?>
                          (Today)
                        <?php endif; ?>
                      </span>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="btn-group" role="group">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $user['phone']) ?>" 
                           class="btn btn-sm btn-outline-success" 
                           title="WhatsApp" 
                           target="_blank">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="customers.php?a=viewCustomer&id=<?= urlencode($user['id']) ?>" 
                           class="btn btn-sm btn-outline-info" title="View Details">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="customers.php?a=edit&id=<?= urlencode($user['id']) ?>" 
                           class="btn btn-sm btn-outline-primary" title="Edit Customer">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="customers.php?a=delete&id=<?= urlencode($user['id']) ?>" 
                           class="btn btn-sm btn-outline-danger" title="Delete Customer"
                           onclick="return confirm('Are you sure you want to delete this customer?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-people" style="font-size: 2rem;"></i>
                                            <p class="mt-2">No customers found.</p>
                                            <a href="customers.php?a=create" class="btn btn-primary btn-sm">
                                                <i class="bi bi-plus-circle"></i> Add First Customer
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (count($users) > 0): ?>
                <div class="card-footer bg-light text-muted">
                    <small>Total Customers: <?= count($users) ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>


