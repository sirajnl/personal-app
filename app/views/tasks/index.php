<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Tasks / Follow-ups</h2>
        <a href="tasks.php?a=create" class="btn btn-primary">
          <i class="bi bi-plus-circle me-1"></i>
          Add Task
        </a>
      </div>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <i class="bi bi-check-circle me-2"></i>
          <?= $_SESSION['success']; unset($_SESSION['success']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="bi bi-exclamation-triangle me-2"></i>
          <?= $_SESSION['error']; unset($_SESSION['error']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-primary">
                <tr>
                  <th>ID</th>
                  <th>Customer</th>
                  <th>Title</th>
                  <th>Follow-up Date</th>
                  <th>Status</th>
                  <th width="140">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($tasks)): ?>
                  <?php foreach ($tasks as $task): ?>
                    <tr>
                      <td>
                        <span class="badge bg-secondary">#<?= htmlspecialchars($task['id']); ?></span>
                      </td>
                      <td>
                        <strong><?= htmlspecialchars($task['customer_name']); ?></strong>
                      </td>
                      <td><?= htmlspecialchars($task['title']); ?></td>
                      <td>
                        <?php 
                          $followupDate = new DateTime($task['followup_date']);
                          $today = new DateTime();
                          $isOverdue = $followupDate < $today;
                          $isToday = $followupDate->format('Y-m-d') === $today->format('Y-m-d');
                          
                          if ($isOverdue) {
                            $badgeClass = 'danger';
                            $text = 'Overdue';
                          } elseif ($isToday) {
                            $badgeClass = 'warning';
                            $text = 'Today';
                          } else {
                            $badgeClass = 'info';
                            $text = '';
                          }
                        ?>
                        <div>
                          <?= $followupDate->format('M j, Y'); ?>
                          <?php if ($text): ?>
                            <br><span class="badge bg-<?= $badgeClass ?> small"><?= $text ?></span>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td>
                        <?php
                          $statusClass = 'secondary';
                          switch (strtolower($task['status'])) {
                            case 'pending': $statusClass = 'warning'; break;
                            case 'completed': $statusClass = 'success'; break;
                            case 'cancelled': $statusClass = 'danger'; break;
                          }
                        ?>
                        <span class="badge bg-<?= $statusClass ?>"><?= htmlspecialchars(ucfirst($task['status'])); ?></span>
                      </td>
                      <td>
                        <div class="btn-group" role="group">
                          <a href="tasks.php?a=edit&id=<?= $task['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit Task">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <a href="tasks.php?a=delete&id=<?= $task['id']; ?>"
                             onclick="return confirm('Are you sure you want to delete this task?');"
                             class="btn btn-sm btn-outline-danger" title="Delete Task">
                            <i class="bi bi-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center py-4">
                      <div class="text-muted">
                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                        <p class="mb-0">No tasks found.</p>
                        <small>Create your first task to get started.</small>
                      </div>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

  </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
