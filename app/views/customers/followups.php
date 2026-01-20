<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">
      
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Customer Follow-ups</h2>
        <a href="customers.php?a=index" class="btn btn-secondary">Back to Customers</a>
      </div>

      <!-- Overdue Follow-ups -->
      <?php if (count($overdue) > 0): ?>
        <div class="card mb-4">
          <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Overdue Follow-ups (<?= count($overdue) ?>)</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Due Date</th>
                    <th>Notes</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($overdue as $customer): ?>
                    <tr>
                      <td><?= htmlspecialchars($customer['name']) ?></td>
                      <td><?= htmlspecialchars(substr($customer['address'] ?? '', 0, 30)) ?><?= strlen($customer['address'] ?? '') > 30 ? '...' : '' ?></td>
                      <td><?= htmlspecialchars($customer['phone']) ?></td>
                      <td>
                        <span class="badge bg-danger">
                          <?= date('M j, Y', strtotime($customer['next_followup_date'])) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars($customer['followup_notes'] ?? 'No notes') ?></td>
                      <td>
                        <a href="customers.php?a=edit&id=<?= $customer['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Upcoming Follow-ups -->
      <div class="card">
        <div class="card-header bg-info text-white">
          <h5 class="mb-0">Upcoming Follow-ups - Next 7 Days (<?= count($upcoming) ?>)</h5>
        </div>
        <div class="card-body">
          <?php if (count($upcoming) > 0): ?>
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Due Date</th>
                    <th>Notes</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($upcoming as $customer): ?>
                    <tr>
                      <td><?= htmlspecialchars($customer['name']) ?></td>
                      <td><?= htmlspecialchars(substr($customer['address'] ?? '', 0, 30)) ?><?= strlen($customer['address'] ?? '') > 30 ? '...' : '' ?></td>
                      <td><?= htmlspecialchars($customer['phone']) ?></td>
                      <td>
                        <?php 
                          $followupDate = new DateTime($customer['next_followup_date']);
                          $today = new DateTime();
                          $isToday = $followupDate->format('Y-m-d') === $today->format('Y-m-d');
                          $badgeClass = $isToday ? 'warning' : 'info';
                        ?>
                        <span class="badge bg-<?= $badgeClass ?>">
                          <?= $followupDate->format('M j, Y') ?>
                          <?= $isToday ? '(Today)' : '' ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars($customer['followup_notes'] ?? 'No notes') ?></td>
                      <td>
                        <a href="customers.php?a=edit&id=<?= $customer['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">No upcoming follow-ups in the next 7 days.</p>
          <?php endif; ?>
        </div>
      </div>

  </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>