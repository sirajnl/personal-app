<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Add Task / Follow-up</h2>
        <a href="tasks.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>
          Back to List
        </a>
      </div>

      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                New Task Details
              </h5>
            </div>
            <div class="card-body">
              <form method="post" action="tasks.php?a=store">

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-person me-1"></i>
                    Customer *
                  </label>
                  <select name="customer_id" class="form-select" required>
                    <option value="">Select Customer</option>
                    <?php foreach ($customers as $cust): ?>
                      <option value="<?= $cust['id']; ?>">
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
                  <input type="text" name="title" class="form-control" required placeholder="Enter task title">
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-journal-text me-1"></i>
                    Description
                  </label>
                  <textarea name="description" class="form-control" rows="4" placeholder="Enter task description (optional)"></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-calendar-event me-1"></i>
                    Follow-up Date & Time *
                  </label>
                  <input type="datetime-local" name="followup_date" class="form-control" required>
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
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                  </select>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Task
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
                <i class="bi bi-info-circle me-1"></i>
                Task Guidelines
              </h6>
            </div>
            <div class="card-body">
              <ul class="list-unstyled small">
                <li class="mb-2">
                  <i class="bi bi-check text-success me-1"></i>
                  Choose a clear, descriptive title
                </li>
                <li class="mb-2">
                  <i class="bi bi-check text-success me-1"></i>
                  Set realistic follow-up dates
                </li>
                <li class="mb-2">
                  <i class="bi bi-check text-success me-1"></i>
                  Add detailed descriptions for complex tasks
                </li>
                <li class="mb-2">
                  <i class="bi bi-check text-success me-1"></i>
                  Update status as you progress
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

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
