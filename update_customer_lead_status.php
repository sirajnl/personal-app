<?php
// Add lead_status column to phpcrm_users table

require_once __DIR__ . '/app/config/database.php';

echo "<h2>Adding Lead Status Column to Users Table</h2>";

// Check if lead_status column exists
$result = $conn->query("SHOW COLUMNS FROM phpcrm_users LIKE 'lead_status'");

if ($result->num_rows == 0) {
    echo "<p>Adding lead_status column...</p>";
    
    $sql = "ALTER TABLE phpcrm_users 
            ADD COLUMN lead_status ENUM('new', 'hot', 'warm', 'cool', 'busy', 'appointment', 'closed') DEFAULT 'new' AFTER status";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Successfully added lead_status column</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding lead_status: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ lead_status column already exists</p>";
}

// Check if user_status column exists
$result = $conn->query("SHOW COLUMNS FROM phpcrm_users LIKE 'user_status'");

if ($result->num_rows == 0) {
    echo "<p>Adding user_status column...</p>";
    
    $sql = "ALTER TABLE phpcrm_users 
            ADD COLUMN user_status ENUM('active', 'inactive') DEFAULT 'active' AFTER lead_status";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Successfully added user_status column</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding user_status: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ user_status column already exists</p>";
}

// Check if next_followup_date column exists
$result = $conn->query("SHOW COLUMNS FROM phpcrm_users LIKE 'next_followup_date'");

if ($result->num_rows == 0) {
    echo "<p>Adding next_followup_date column...</p>";
    
    $sql = "ALTER TABLE phpcrm_users 
            ADD COLUMN next_followup_date DATE NULL AFTER user_status";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Successfully added next_followup_date column</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding next_followup_date: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ next_followup_date column already exists</p>";
}

// Check if followup_notes column exists
$result = $conn->query("SHOW COLUMNS FROM phpcrm_users LIKE 'followup_notes'");

if ($result->num_rows == 0) {
    echo "<p>Adding followup_notes column...</p>";
    
    $sql = "ALTER TABLE phpcrm_users 
            ADD COLUMN followup_notes TEXT NULL AFTER next_followup_date";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Successfully added followup_notes column</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding followup_notes: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ followup_notes column already exists</p>";
}

// Update existing users to have default values
echo "<br><h3>Setting default values for existing users...</h3>";
$conn->query("UPDATE phpcrm_users SET lead_status = 'new' WHERE lead_status IS NULL");
$conn->query("UPDATE phpcrm_users SET user_status = 'active' WHERE user_status IS NULL");

echo "<p style='color: green;'>✓ All done!</p>";

// Show final table structure
echo "<h3>Updated Table Structure:</h3>";
$result = $conn->query("SHOW COLUMNS FROM phpcrm_users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Column Name</th><th>Type</th><th>Default</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Default']}</td></tr>";
}
echo "</table>";

echo "<br><p><a href='customers.php'>Go to Customers Page</a></p>";

$conn->close();
?>
