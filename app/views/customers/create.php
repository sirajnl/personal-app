<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">
    <h2 class="mb-4">Add New Customer</h2>

      <?php if ($successMsg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
      <?php endif; ?>

      <?php if ($errorMsg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="customers.php?a=store">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="name" name="name" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone</label>
          <input type="text" class="form-control" id="phone" name="phone" required value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label for="company_address" class="form-label">Address</label>
          <textarea class="form-control" id="company_address" name="company_address" rows="3" required><?= htmlspecialchars($old['company_address'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
          <label for="status" class="form-label">Customer Status *</label>
          <select name="status" id="status" class="form-select" required>
            <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="potential" <?= ($old['status'] ?? '') === 'potential' ? 'selected' : '' ?>>Potential</option>
            <option value="vip" <?= ($old['status'] ?? '') === 'vip' ? 'selected' : '' ?>>VIP</option>
            <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            <option value="blocked" <?= ($old['status'] ?? '') === 'blocked' ? 'selected' : '' ?>>Blocked</option>
          </select>
          <div class="form-text">Customer account status</div>
        </div>

        <div class="mb-3">
          <label for="user_status" class="form-label">Lead Status</label>
          <select name="user_status" id="user_status" class="form-select" required>
            <option value="" disabled <?= empty($old['user_status']) ? 'selected' : '' ?>>Select Lead Status</option>
            <option value="hot" <?= ($old['user_status'] ?? '') === 'hot' ? 'selected' : '' ?>>Hot</option>
            <option value="warm" <?= ($old['user_status'] ?? 'warm') === 'warm' ? 'selected' : '' ?>>Warm</option>
            <option value="busy" <?= ($old['user_status'] ?? '') === 'busy' ? 'selected' : '' ?>>Busy</option>
            <option value="cool" <?= ($old['user_status'] ?? '') === 'cool' ? 'selected' : '' ?>>Cool</option>
            <option value="appointment" <?= ($old['user_status'] ?? '') === 'appointment' ? 'selected' : '' ?>>Appointment</option>
            <option value="closed" <?= ($old['user_status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
          </select>
          <div class="form-text">Lead qualification status</div>
        </div>

        <button type="submit" class="btn btn-primary">Add Customer</button>
        <a href="customers.php" class="btn btn-secondary ms-2">Cancel</a>
      </form>

  </div>
</main>

<script>
function setFollowupDate(days) {
    const today = new Date();
    const followupDate = new Date(today.getTime() + (days * 24 * 60 * 60 * 1000));
    const dateString = followupDate.toISOString().split('T')[0];
    document.getElementById('next_followup_date').value = dateString;
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>