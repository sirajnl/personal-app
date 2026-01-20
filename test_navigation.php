<?php
session_start();

// Simulate logged in user for testing
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'test_user';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Test - Access Credit Co-operative</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="public/css/login.css" rel="stylesheet">
</head>
<body>
    <div class="main-wrapper">
        <?php include 'app/includes/header.php'; ?>
        
        <div class="content-wrapper">
            <?php include 'app/includes/left.php'; ?>
            
            <main class="content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="mb-0">Navigation Test</h4>
                                </div>
                                <div class="card-body">
                                    <h5>Testing Navigation Menu Visibility</h5>
                                    <p>This page is used to test that all navigation menu items are visible and properly positioned.</p>
                                    
                                    <div class="alert alert-info">
                                        <h6>Expected Navigation Items:</h6>
                                        <ul class="mb-0">
                                            <li>Dashboard</li>
                                            <li>Leads</li>
                                            <li>Customers</li>
                                            <li>Tasks / Follow-ups</li>
                                            <li>Notes / Activities</li>
                                            <li><strong>Financial Products</strong> (Section Header)</li>
                                            <li>Products</li>
                                            <li>Applications</li>
                                            <li>Staff Performance</li>
                                            <li><strong>System</strong> (Section Header)</li>
                                            <li>Change Password</li>
                                            <li>Logout</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="alert alert-success">
                                        <strong>Instructions:</strong>
                                        <ol class="mb-0">
                                            <li>Check that all menu items listed above are visible in the left sidebar</li>
                                            <li>Verify that section headers are properly styled</li>
                                            <li>Ensure no menu items are cut off or hidden</li>
                                            <li>Test that all links are clickable and functional</li>
                                            <li>Check that the sidebar scrolls properly if needed</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        
        <?php include 'app/includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>