<?php
// Create staff table migration

require_once __DIR__ . '/app/config/database.php';

$sql = "
CREATE TABLE IF NOT EXISTS `phpcrm_staff` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

if ($conn->query($sql)) {
    echo "✓ Staff table created successfully!<br>";
    
    // Insert sample staff
    $insertSql = "INSERT INTO phpcrm_staff (name, role) VALUES 
                  ('Administrator', 'Manager'),
                  ('Sales Agent 1', 'Sales Executive'),
                  ('Sales Agent 2', 'Sales Executive')";
    
    if ($conn->query($insertSql)) {
        echo "✓ Sample staff members added!<br>";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
echo "<br><a href='staff.php'>Go to Staff Management</a>";
?>
