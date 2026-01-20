<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Debug User';
require_once __DIR__ . '/app/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Layout Debug</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f2f5;
      color: #333;
    }

    .main-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      border: 3px solid purple;
    }

    .content-wrapper {
      display: flex;
      flex: 1;
      min-height: calc(100vh - 56px);
      border: 3px solid red;
    }

    .sidebar {
      width: 250px;
      min-width: 250px;
      max-width: 250px;
      background-color: #4a4a4a;
      border: 3px solid blue;
      padding: 1rem;
    }

    main.content-area {
      flex: 1;
      background-color: #fff;
      padding: 2rem;
      border: 3px solid green;
    }

    .navbar {
      background-color: #1e73be !important;
      border: 3px solid orange;
    }

    footer {
      background-color: #1e73be;
      color: white;
      padding: 1rem;
      text-align: center;
      border: 3px solid yellow;
    }
  </style>
</head>
<body>
<div class="main-wrapper">
  <!-- Top Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Access Credit Co-operative</a>
      <span class="navbar-text text-white">Welcome, Debug User</span>
    </div>
  </nav>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    
    <!-- Sidebar -->
    <nav class="sidebar">
      <div style="color: white;">
        <h5>Navigation</h5>
        <ul style="list-style: none; padding: 0;">
          <li><a href="#" style="color: #cfd8dc; text-decoration: none; display: block; padding: 8px 0;">Dashboard</a></li>
          <li><a href="#" style="color: #cfd8dc; text-decoration: none; display: block; padding: 8px 0;">Leads</a></li>
          <li><a href="#" style="color: #cfd8dc; text-decoration: none; display: block; padding: 8px 0;">Customers</a></li>
          <li><a href="#" style="color: #cfd8dc; text-decoration: none; display: block; padding: 8px 0;">Tasks</a></li>
        </ul>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="content-area">
      <h2>Debug Layout Test</h2>
      <p>This is the main content area. If you can see this properly with:</p>
      <ul>
        <li>Purple border around the entire wrapper</li>
        <li>Orange border around the top navigation</li>
        <li>Red border around the content wrapper</li>
        <li>Blue border around the sidebar (left)</li>
        <li>Green border around this main content (right)</li>
        <li>Yellow border around the footer (bottom)</li>
      </ul>
      <p>Then the layout structure is working correctly.</p>
      
      <div class="alert alert-info">
        <strong>Layout Test:</strong> The sidebar should be on the left, this content on the right, and footer at the bottom.
      </div>
    </main>

  </div> <!-- End content-wrapper -->

  <!-- Footer -->
  <footer>
    <div>© 2025 Access Credit Co-operative. Debug Footer.</div>
  </footer>

</div> <!-- End main-wrapper -->

</body>
</html>