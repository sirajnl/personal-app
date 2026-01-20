<?php
// Add status column to customers table

require_once __DIR__ . '/app/config/database.php';

// Check if column exists
$checkSql = "SHOW COLUMNS FROM phpcrm_customers LIKE 'status'";
$result = $conn->query($checkSql);

if ($result->num_rows == 0) {
    // Add status column
    $sql = "ALTER TABLE phpcrm_customers 
            ADD COLUMN status ENUM('active', 'inactive', 'potential', 'vip', 'blocked') 
            NOT NULL DEFAULT 'active' AFTER phone";
    
    if ($conn->query($sql)) {
        echo "✓ Status column added to customers table successfully!<br>";
    } else {
        echo "Error: " . $conn->error . "<br>";
    }
} else {
    echo "✓ Status column already exists!<br>";
}

$conn->close();
echo "<br><a href='public/customers.php'>Go to Customers</a>";
?>
