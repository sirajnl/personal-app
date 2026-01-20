<?php
// Check Staff Performance Setup

require_once __DIR__ . '/app/config/database.php';

echo "<h2>Staff Performance System Check</h2>";

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
echo "<p>✓ Database connection: OK</p>";

// Check users table
$usersQuery = "SELECT id, full_name, email, status FROM phpcrm_users WHERE status = 1";
$usersResult = $conn->query($usersQuery);

echo "<h3>Active Staff Members:</h3>";
if ($usersResult && $usersResult->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Full Name</th><th>Email</th></tr>";
    while ($user = $usersResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['full_name']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No active staff members found.</p>";
}

// Check customer products with staff assignments
$month = date('n');
$year = date('Y');

$productsQuery = "SELECT 
    cp.staff_id,
    u.full_name,
    p.product_type,
    COUNT(*) as count,
    SUM(cp.amount) as total_amount
FROM phpcrm_customer_products cp
LEFT JOIN phpcrm_users u ON u.id = cp.staff_id
LEFT JOIN phpcrm_products p ON p.id = cp.product_id
WHERE MONTH(cp.created_at) = ? AND YEAR(cp.created_at) = ?
GROUP BY cp.staff_id, p.product_type
ORDER BY u.full_name, p.product_type";

$stmt = $conn->prepare($productsQuery);
$stmt->bind_param('ii', $month, $year);
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Applications This Month (". date('F Y') ."):</h3>";
if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Staff ID</th><th>Staff Name</th><th>Product Type</th><th>Count</th><th>Total Amount</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['staff_id']}</td>";
        echo "<td>{$row['full_name']}</td>";
        echo "<td>{$row['product_type']}</td>";
        echo "<td>{$row['count']}</td>";
        echo "<td>₹" . number_format($row['total_amount'], 2) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No applications found for this month.</p>";
}

// Check staff performance table
$perfQuery = "SELECT sp.*, u.full_name 
              FROM phpcrm_staff_performance sp
              LEFT JOIN phpcrm_users u ON u.id = sp.staff_id
              WHERE sp.month = ? AND sp.year = ?
              ORDER BY sp.total_amount DESC";

$stmt2 = $conn->prepare($perfQuery);
$stmt2->bind_param('ii', $month, $year);
$stmt2->execute();
$perfResult = $stmt2->get_result();

echo "<h3>Staff Performance Records (". date('F Y') ."):</h3>";
if ($perfResult && $perfResult->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Staff Name</th><th>Total Applications</th><th>Total Amount</th><th>Last Updated</th></tr>";
    while ($perf = $perfResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$perf['full_name']}</td>";
        echo "<td>{$perf['total_applications']}</td>";
        echo "<td>₹" . number_format($perf['total_amount'], 2) . "</td>";
        echo "<td>{$perf['updated_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No performance records found. Click 'Refresh Data' on the Staff Performance page to generate them.</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Visit <a href='public/staff_performance.php'>Staff Performance Page</a></li>";
echo "<li>Click 'Refresh Data' to calculate performance for all staff</li>";
echo "<li>Staff performance is automatically updated when new applications are created</li>";
echo "</ul>";

$conn->close();
?>
