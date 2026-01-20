<?php
// Add Sample Staff Members

require_once __DIR__ . '/app/config/database.php';

echo "<h2>Add Sample Staff Members</h2>";

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Sample staff members to add
$sampleStaff = [
    ['username' => 'john.doe', 'email' => 'john.doe@phpcrm.com', 'full_name' => 'John Doe', 'password' => 'staff123'],
    ['username' => 'jane.smith', 'email' => 'jane.smith@phpcrm.com', 'full_name' => 'Jane Smith', 'password' => 'staff123'],
    ['username' => 'mike.wilson', 'email' => 'mike.wilson@phpcrm.com', 'full_name' => 'Mike Wilson', 'password' => 'staff123'],
    ['username' => 'sarah.johnson', 'email' => 'sarah.johnson@phpcrm.com', 'full_name' => 'Sarah Johnson', 'password' => 'staff123'],
    ['username' => 'david.brown', 'email' => 'david.brown@phpcrm.com', 'full_name' => 'David Brown', 'password' => 'staff123'],
];

echo "<p>Adding sample staff members...</p>";

$added = 0;
$skipped = 0;

foreach ($sampleStaff as $staff) {
    // Check if user already exists
    $checkSql = "SELECT id FROM phpcrm_users WHERE email = ? OR username = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param('ss', $staff['email'], $staff['username']);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        echo "<p>⊘ Skipped: {$staff['full_name']} (already exists)</p>";
        $skipped++;
        $checkStmt->close();
        continue;
    }
    $checkStmt->close();
    
    // Hash password
    $passwordHash = password_hash($staff['password'], PASSWORD_DEFAULT);
    
    // Insert new staff member
    $insertSql = "INSERT INTO phpcrm_users (username, email, password_hash, full_name, status) 
                  VALUES (?, ?, ?, ?, 1)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param('ssss', $staff['username'], $staff['email'], $passwordHash, $staff['full_name']);
    
    if ($insertStmt->execute()) {
        echo "<p>✓ Added: {$staff['full_name']} ({$staff['email']})</p>";
        $added++;
    } else {
        echo "<p>✗ Failed to add: {$staff['full_name']}</p>";
    }
    $insertStmt->close();
}

echo "<hr>";
echo "<p><strong>Summary:</strong></p>";
echo "<ul>";
echo "<li>Added: {$added} staff members</li>";
echo "<li>Skipped: {$skipped} (already exist)</li>";
echo "</ul>";

echo "<p><strong>Default Password for all staff:</strong> staff123</p>";

// Show all current staff
$allStaffQuery = "SELECT id, username, email, full_name, status FROM phpcrm_users ORDER BY full_name";
$allStaffResult = $conn->query($allStaffQuery);

echo "<h3>All Staff Members:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Status</th></tr>";
while ($user = $allStaffResult->fetch_assoc()) {
    $statusText = $user['status'] == 1 ? 'Active' : 'Inactive';
    echo "<tr>";
    echo "<td>{$user['id']}</td>";
    echo "<td>{$user['username']}</td>";
    echo "<td>{$user['full_name']}</td>";
    echo "<td>{$user['email']}</td>";
    echo "<td>{$statusText}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<p><a href='check_staff_performance.php'>Check Staff Performance Setup</a></p>";
echo "<p><a href='public/staff_performance.php'>Go to Staff Performance Page</a></p>";

$conn->close();
?>
