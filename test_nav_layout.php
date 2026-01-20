<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test User';
require_once __DIR__ . '/app/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Navigation Test</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="public/css/login.css" rel="stylesheet" />
</head>
<body>
<div class="main-wrapper">
  <!-- Top Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Access Credit Co-operative</a>
      <span class="navbar-text text-white">Welcome, Test User</span>
    </div>
  </nav>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    
    <!-- Sidebar Navigation -->
    <nav class="sidebar">
      <ul class="nav flex-column">

        <li class="nav-item">
          <a href="public/dashboard.php" class="nav-link active">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a href="public/customers.php" class="nav-link">
            <i class="bi bi-people me-2"></i>
            Customers
          </a>
        </li>

        <li class="nav-item">
          <a href="public/tasks.php" class="nav-link">
            <i class="bi bi-check2-square me-2"></i>
            Tasks / Follow-ups
          </a>
        </li>

        <li class="nav-item">
          <a href="public/notes.php" class="nav-link">
            <i class="bi bi-journal-text me-2"></i>
            Notes / Activities
          </a>
        </li>

        <!-- Financial Products Section -->
        <div class="sidebar-heading">
          <i class="bi bi-bank me-1"></i>
          Financial Products
        </div>

        <li class="nav-item">
          <a href="public/products.php" class="nav-link">
            <i class="bi bi-box me-2"></i>
            Products
          </a>
        </li>

        <li class="nav-item">
          <a href="public/customer_products.php" class="nav-link">
            <i class="bi bi-file-earmark-text me-2"></i>
            Applications
          </a>
        </li>

        <li class="nav-item">
          <a href="public/staff_performance.php" class="nav-link">
            <i class="bi bi-graph-up me-2"></i>
            Staff Performance
          </a>
        </li>

        <!-- System Section -->
        <div class="sidebar-heading">
          <i class="bi bi-gear me-1"></i>
          System
        </div>

        <li class="nav-item">
          <a href="public/change_password.php" class="nav-link">
            <i class="bi bi-key me-2"></i>
            Change Password
          </a>
        </li>

        <li class="nav-item">
          <a href="public/index.php?a=logout" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
          </a>
        </li>

      </ul>
    </nav>

    <!-- Main Content -->
    <main class="content-area">
      <h2>Navigation Test</h2>
      <p>This page tests the complete navigation menu. All menu items should be visible:</p>
      
      <div class="row">
        <div class="col-md-6">
          <h5>Main Navigation:</h5>
          <ul>
            <li>✅ Dashboard</li>
            <li>✅ Customers</li>
            <li>✅ Tasks / Follow-ups</li>
            <li>✅ Notes / Activities</li>
          </ul>
        </div>
        <div class="col-md-6">
          <h5>Financial Products:</h5>
          <ul>
            <li>✅ Products</li>
            <li>✅ Applications</li>
            <li>✅ Staff Performance</li>
          </ul>
          
          <h5>System:</h5>
          <ul>
            <li>✅ Change Password</li>
            <li>✅ Logout</li>
          </ul>
        </div>
      </div>
      
      <div class="alert alert-info mt-4">
        <strong>Navigation Test:</strong> All menu items should be visible in the left sidebar. If any are missing, there may be a CSS or layout issue.
      </div>
    </main>

  </div> <!-- End content-wrapper -->

  <!-- Footer -->
  <footer>
    <div>© 2025 Access Credit Co-operative. Navigation Test Footer.</div>
  </footer>

</div> <!-- End main-wrapper -->

</body>
</html>