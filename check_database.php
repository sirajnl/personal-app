<?php
// Check database connection and user data

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'phpcrm_free';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "\n");
}

echo "✓ Connected to database: $db\n\n";

// Check if users table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'phpcrm_users'");
if (mysqli_num_rows($result) > 0) {
    echo "✓ Table 'phpcrm_users' exists\n\n";
    
    // Get all users
    $users = mysqli_query($conn, "SELECT id, username, email, full_name FROM phpcrm_users");
    
    if (mysqli_num_rows($users) > 0) {
        echo "Users in database:\n";
        echo "-------------------\n";
        while ($row = mysqli_fetch_assoc($users)) {
            echo "ID: {$row['id']}\n";
            echo "Username: {$row['username']}\n";
            echo "Email: {$row['email']}\n";
            echo "Full Name: {$row['full_name']}\n";
            echo "-------------------\n";
        }
    } else {
        echo "✗ No users found in database!\n";
    }
} else {
    echo "✗ Table 'phpcrm_users' does NOT exist\n";
    echo "\nAvailable tables:\n";
    $tables = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_array($tables)) {
        echo "  - {$row[0]}\n";
    }
}

mysqli_close($conn);
?>
