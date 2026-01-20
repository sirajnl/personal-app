<?php
/*
 * Update Status Enum Script
 * This script updates the user_status enum to use lead status values
 */

// Database configuration - update these with your settings
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'phpcrm_free'; // Change this to your database name

try {
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "Connected to database successfully.\n\n";
    
    // Update the enum values for user_status
    $sql = "ALTER TABLE phpcrm_customers MODIFY COLUMN user_status ENUM('hot','warm','busy','cool','appointment','closed') NOT NULL DEFAULT 'warm'";
    
    if ($conn->query($sql)) {
        echo "✓ Successfully updated user_status enum values\n";
        echo "New status options: hot, warm, busy, cool, appointment, closed\n";
        echo "Default status: warm\n\n";
        
        // Update any existing 'active' records to 'warm'
        $updateSql = "UPDATE phpcrm_customers SET user_status = 'warm' WHERE user_status = 'active'";
        if ($conn->query($updateSql)) {
            echo "✓ Updated existing 'active' customers to 'warm'\n";
        }
        
        // Update any existing 'inactive' records to 'closed'
        $updateSql2 = "UPDATE phpcrm_customers SET user_status = 'closed' WHERE user_status = 'inactive'";
        if ($conn->query($updateSql2)) {
            echo "✓ Updated existing 'inactive' customers to 'closed'\n";
        }
        
    } else {
        echo "✗ Error updating enum: " . $conn->error . "\n";
    }
    
    echo "\n🎉 Status enum update completed!\n";
    echo "You can now use the new lead status options in the customer form.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>