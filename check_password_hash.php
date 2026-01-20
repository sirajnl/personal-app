<?php
// Check the actual password hash in the database

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'phpcrm_free';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "\n");
}

echo "Checking password hash in database...\n\n";

// Get the user with password hash
$result = mysqli_query($conn, "SELECT id, email, password_hash FROM phpcrm_users WHERE email = 'admin@phpcrm.com'");

if ($row = mysqli_fetch_assoc($result)) {
    echo "User found:\n";
    echo "Email: {$row['email']}\n";
    echo "Password Hash: {$row['password_hash']}\n\n";
    
    $hash = $row['password_hash'];
    
    // Test various passwords
    $passwords = [
        '123456',
        'admin',
        'password',
        'admin123',
        'Admin@123',
        'phpcrm',
        'admin@phpcrm.com'
    ];
    
    echo "Testing passwords:\n";
    echo "-------------------\n";
    foreach ($passwords as $pwd) {
        $verify = password_verify($pwd, $hash);
        if ($verify) {
            echo "✓ MATCH: '$pwd'\n";
        } else {
            echo "✗ No match: '$pwd'\n";
        }
    }
} else {
    echo "User not found!\n";
}

mysqli_close($conn);
?>
