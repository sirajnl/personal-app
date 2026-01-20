<?php
session_start();
$_SESSION['user_id'] = 1; // Fake login for testing
$_SESSION['user_name'] = 'Test User';

require_once __DIR__ . '/app/config/config.php';
?>

<?php include __DIR__ . '/app/includes/header.php'; ?>

<?php include __DIR__ . '/app/includes/left.php'; ?>

    <!-- Main Content -->
    <main class="content-area">
      <h2 class="mb-4">Layout Test Page</h2>
      
      <div class="alert alert-info">
        <h5>Layout Test</h5>
        <p>If you can see this content properly with the sidebar on the left and this main content area, the layout is working correctly.</p>
      </div>
      
      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              Test Card 1
            </div>
            <div class="card-body">
              <p>This is a test card to verify the layout is working properly.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              Test Card 2
            </div>
            <div class="card-body">
              <p>Another test card to check responsive layout.</p>
            </div>
          </div>
        </div>
      </div>
      
      <div class="mt-4">
        <a href="public/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <a href="public/customers.php" class="btn btn-secondary">Go to Customers</a>
      </div>
      
    </main>

  </div> <!-- End content-wrapper -->

<?php include __DIR__ . '/app/includes/footer.php'; ?>