<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Edit Task / Follow-up</h2>
        <a href="tasks.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>
          Back to List
        </a>
      </div>

      <?php if (!$task): ?>
        <div class="alert alert-danger">
          <i class="bi bi-exclamation-triangle me-2"></i>
          Task not found.
        </div>
      <?php else: ?>

      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="bi bi-pencil me-2"></i>
                Edit Task #<?= htmlspecialchars($task['id']); ?>
              </h5>
            </div>
            <div class="card-body">
              <form method="post" action="tasks.php?a=update">
                <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']); ?>">

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-person me-1"></i>
                    Customer *
                  </label>
                  <select name="customer_id" class="form-select" required>
                    <option value="">Select Customer</option>
                    <?php foreach ($customers as $cust): ?>
                      <option value="<?= $cust['id']; ?>" <?= ($task['customer_id'] == $cust['id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cust['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-card-text me-1"></i>
                    Title *
                  </label>
                  <input type="text" name="title" class="form-control"
                         value="<?= htmlspecialchars($task['title']); ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-journal-text me-1"></i>
                    Description
                  </label>
                  <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($task['description']); ?></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-calendar-event me-1"></i>
                    Follow-up Date & Time *
                  </label>
                  <input type="datetime-local" name="followup_date" class="form-control"
                         value="<?= str_replace(' ', 'T', htmlspecialchars($task['followup_date'])); ?>" required>
                  <div class="form-text">
                    Quick options: 
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setTaskDate(1)">Tomorrow 9 AM</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setTaskDate(7)">Next Week</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setTaskDate(30)">Next Month</button>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-flag me-1"></i>
                    Status
                  </label>
                  <select name="status" class="form-select">
                    <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                  </select>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Update Task
                  </button>
                  <a href="tasks.php" class="btn btn-outline-secondary">Cancel</a>
                </div>

              </form>
            </div>
          </div>
        </div>
        
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header">
              <h6 class="card-title mb-0">
                <i class="bi bi-clock-history me-1"></i>
                Task History
              </h6>
            </div>
            <div class="card-body">
              <div class="small text-muted">
                <div class="mb-2">
                  <strong>Created:</strong><br>
                  <?= date('M j, Y g:i A', strtotime($task['created_at'])); ?>
                </div>
                <?php if (!empty($task['updated_at'])): ?>
                <div class="mb-2">
                  <strong>Last Updated:</strong><br>
                  <?= date('M j, Y g:i A', strtotime($task['updated_at'])); ?>
                </div>
                <?php endif; ?>
                <div>
                  <strong>Current Status:</strong><br>
                  <span class="badge bg-<?= $task['status'] === 'completed' ? 'success' : 'warning' ?>">
                    <?= ucfirst($task['status']); ?>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php endif; ?>

  </div>
</main>

<script>
function setTaskDate(days) {
    const now = new Date();
    const taskDate = new Date(now.getTime() + (days * 24 * 60 * 60 * 1000));
    
    // Set to 9 AM
    taskDate.setHours(9, 0, 0, 0);
    
    // Format for datetime-local input
    const year = taskDate.getFullYear();
    const month = String(taskDate.getMonth() + 1).padStart(2, '0');
    const day = String(taskDate.getDate()).padStart(2, '0');
    const hours = String(taskDate.getHours()).padStart(2, '0');
    const minutes = String(taskDate.getMinutes()).padStart(2, '0');
    
    const dateTimeString = `${year}-${month}-${day}T${hours}:${minutes}`;
    document.querySelector('input[name="followup_date"]').value = dateTimeString;
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
