<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
  <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="m-0">Change Password</h2>
    </div>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card" style="max-width: 500px;">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="bi bi-key"></i> Update Your Password
        </h5>
      </div>
      <div class="card-body">
        <form method="post" action="change_password.php?a=update">
          
          <div class="mb-3">
            <label class="form-label">Current Password *</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">New Password *</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm New Password *</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Update Password
          </button>
        </form>
      </div>
    </div>

  </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
