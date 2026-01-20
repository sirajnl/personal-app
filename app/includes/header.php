<?php
// app/includes/header.php - top navigation bar
$adminName = $_SESSION['admin_name'] ?? ($_SESSION['user_name'] ?? 'User');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Access Credit Co-operative - CRM System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="css/login.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }
    
    /* Fixed navbar at top */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1030;
      height: 56px;
    }
    
    /* Fixed sidebar */
    .sidebar {
      position: fixed;
      top: 56px;
      left: 0;
      bottom: 0;
      width: 240px;
      background-color: #f8f9fa;
      border-right: 1px solid #dee2e6;
      overflow-y: auto;
      z-index: 1020;
    }
    
    .sidebar-content {
      padding: 1rem 0;
    }
    
    .sidebar .nav-link {
      color: #333;
      padding: 0.75rem 1rem;
      border-left: 3px solid transparent;
      transition: all 0.2s;
    }
    
    .sidebar .nav-link:hover {
      background-color: #e9ecef;
      border-left-color: #0d6efd;
    }
    
    .sidebar .nav-link.active {
      background-color: #e7f1ff;
      color: #0d6efd;
      border-left-color: #0d6efd;
      font-weight: 500;
    }
    
    .sidebar-heading {
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: #6c757d;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-top: 1rem;
    }
    
    /* Main content area */
    .main-content {
      margin-left: 240px;
      margin-top: 56px;
      padding: 1.5rem;
      min-height: calc(100vh - 56px);
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s;
      }
      
      .sidebar.show {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
    }
    
    /* Card styling */
    .card {
      border: 1px solid #dee2e6;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      margin-bottom: 1rem;
    }
    
    .card-header {
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <!-- Fixed Top Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
        <img src="<?php echo company_logo; ?>" alt="<?php echo company_name; ?>" width="30" height="30" class="me-2">
        <?php echo company_name; ?>
      </a>
      
      <!-- Mobile menu toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <div class="navbar-nav ms-auto">
          <span class="navbar-text text-white me-3">
            <i class="bi bi-person-circle me-1"></i>
            Welcome, <?= htmlspecialchars($adminName) ?>
          </span>
          <a href="index.php?a=logout" class="btn btn-outline-light btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i>
            Logout
          </a>
        </div>
      </div>
    </div>
  </nav>

