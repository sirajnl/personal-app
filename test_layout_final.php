<?php
// Test script to verify layout structure
echo "Testing layout structure...\n\n";

// Check if key layout files exist and have proper structure
$files_to_check = [
    'app/includes/header.php',
    'app/includes/left.php', 
    'app/includes/footer.php',
    'public/css/login.css',
    'app/views/dashboard/index.php',
    'app/views/customers/index.php',
    'app/views/tasks/index.php',
    'app/views/leads/index.php',
    'app/views/notes/index.php',
    'app/views/products/index.php',
    'app/views/staff_performance/index.php',
    'app/views/customer_products/index.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Check for key layout elements
        $has_header = strpos($content, 'includes/header.php') !== false;
        $has_sidebar = strpos($content, 'includes/left.php') !== false;
        $has_main_content = strpos($content, 'main-content') !== false;
        $has_footer = strpos($content, 'includes/footer.php') !== false;
        $has_bootstrap_icons = strpos($content, 'bi bi-') !== false;
        
        echo "File: $file\n";
        echo "  - Header include: " . ($has_header ? "✓" : "✗") . "\n";
        echo "  - Sidebar include: " . ($has_sidebar ? "✓" : "✗") . "\n";
        echo "  - Main content wrapper: " . ($has_main_content ? "✓" : "✗") . "\n";
        echo "  - Footer include: " . ($has_footer ? "✓" : "✗") . "\n";
        echo "  - Bootstrap icons: " . ($has_bootstrap_icons ? "✓" : "✗") . "\n";
        echo "\n";
    } else {
        echo "File: $file - NOT FOUND\n\n";
    }
}

echo "Layout structure test completed!\n";
?>