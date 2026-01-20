<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">
    <h2 class="mb-4">Edit Customer</h2>

      <?php if (!empty($successMsg)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
      <?php endif; ?>

      <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="customers.php?a=update">
        <input type="hidden" name="id" value="<?= $customer['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" required
                 value="<?= htmlspecialchars($customer['name']) ?>">
        </div>
        
        <div class="mb-3">
          <label class="form-label">Role / Designation</label>
          <input type="text" class="form-control" name="role" required
                 value="<?= htmlspecialchars($customer['role']) ?>">
        </div>
        
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" required
                 value="<?= htmlspecialchars($customer['email']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" class="form-control" name="phone" required
                 value="<?= htmlspecialchars($customer['phone']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <textarea class="form-control" name="address" rows="3" required><?= htmlspecialchars($customer['address']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Customer Status *</label>
          <select name="status" class="form-select" required>
            <option value="active" <?= ($customer['status'] ?? 'active')=='active'?'selected':'' ?>>Active</option>
            <option value="potential" <?= ($customer['status'] ?? '')=='potential'?'selected':'' ?>>Potential</option>
            <option value="vip" <?= ($customer['status'] ?? '')=='vip'?'selected':'' ?>>VIP</option>
            <option value="inactive" <?= ($customer['status'] ?? '')=='inactive'?'selected':'' ?>>Inactive</option>
            <option value="blocked" <?= ($customer['status'] ?? '')=='blocked'?'selected':'' ?>>Blocked</option>
          </select>
          <div class="form-text">Customer account status</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Lead Status</label>
          <select name="lead_status" class="form-select" required>
            <option value="warm" <?= $customer['lead_status']=='warm'?'selected':'' ?>>Warm</option>
            <option value="cool" <?= $customer['lead_status']=='cool'?'selected':'' ?>>Cool</option>
            <option value="hot" <?= $customer['lead_status']=='hot'?'selected':'' ?>>Hot</option>
            <option value="busy" <?= $customer['lead_status']=='busy'?'selected':'' ?>>Busy</option>
            <option value="closed" <?= $customer['lead_status']=='closed'?'selected':'' ?>>Closed</option>
            <option value="appointment" <?= $customer['lead_status']=='appointment'?'selected':'' ?>>Appointment</option>
          </select>
          <div class="form-text">Lead qualification status</div>
        </div>

        <div class="mb-3">
          <label class="form-label">User Status (Legacy)</label>
          <select name="user_status" class="form-select" required>
            <option value="active"   <?= $customer['user_status']=='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $customer['user_status']=='inactive'?'selected':'' ?>>Inactive</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="next_followup_date" class="form-label">Next Follow-up Date</label>
          <input type="date" class="form-control" id="next_followup_date" name="next_followup_date" 
                 value="<?= htmlspecialchars($customer['next_followup_date'] ?? '') ?>">
          <div class="form-text">
            Quick options: 
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setFollowupDate(1)">Tomorrow</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setFollowupDate(7)">1 Week</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setFollowupDate(30)">1 Month</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setFollowupDate(90)">3 Months</button>
          </div>
        </div>

        <div class="mb-3">
          <label for="followup_notes" class="form-label">Follow-up Notes</label>
          <textarea class="form-control" id="followup_notes" name="followup_notes" rows="3" 
                    placeholder="Add notes about what to discuss in the next follow-up..."><?= htmlspecialchars($customer['followup_notes'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="customers.php?a=index" class="btn btn-secondary ms-2">Cancel</a>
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