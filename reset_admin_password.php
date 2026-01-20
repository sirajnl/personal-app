<?php
// Reset admin password to 123456

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'phpcrm_free';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "\n");
}

// Create new password hash for '123456'
$new_password = '123456';
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

echo "Resetting admin password...\n\n";
echo "New password: $new_password\n";
echo "New hash: $new_hash\n\n";

// Update the password
$stmt = $conn->prepare("UPDATE phpcrm_users SET password_hash = ? WHERE email = 'admin@phpcrm.com'");
$stmt->bind_param("s", $new_hash);

if ($stmt->execute()) {
    echo "✓ Password updated successfully!\n\n";
    echo "Login credentials:\n";
    echo "Email: admin@phpcrm.com\n";
    echo "Password: 123456\n";
} else {
    echo "✗ Failed to update password: " . $stmt->error . "\n";
}

$stmt->close();
mysqli_close($conn);
?>
