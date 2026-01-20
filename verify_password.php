<?php
// Test script to verify what password matches the hash in the database

$hash = '$2y$10$Hu4FiITudYgpDGVA8/u5yeFSzIG3xifeA38Lsk8RACYkxASL4.JcW';

// Test common passwords
$passwords = [
    '123456',
    'admin',
    'password',
    'admin123',
    'Admin@123',
    'accesscreditcoop',
    'admin@accesscreditcoop.com'
];

echo "Testing password hash...\n\n";

foreach ($passwords as $pwd) {
    if (password_verify($pwd, $hash)) {
        echo "✓ MATCH FOUND: '$pwd'\n";
    } else {
        echo "✗ No match: '$pwd'\n";
    }
}

echo "\n";
?>
