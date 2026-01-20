<?php
/**
 * Fix Navigation Layout Script
 * Updates all view files to use the correct layout structure
 */

echo "Starting navigation layout fix...\n";

// Define the view files that need to be updated
$viewFiles = [
    'app/views/customers/index.php',
    'app/views/customers/create.php',
    'app/views/customers/edit.php',
    'app/views/customers/followups.php',
    'app/views/leads/index.php',
    'app/views/leads/create.php',
    'app/views/leads/edit.php',
    'app/views/tasks/index.php',
    'app/views/tasks/create.php',
    'app/views/tasks/edit.php',
    'app/views/notes/index.php',
    'app/views/notes/create.php',
    'app/views/products/index.php',
    'app/views/products/create.php',
    'app/views/products/edit.php',
    'app/views/customer_products/index.php',
    'app/views/customer_products/create.php',
    'app/views/customer_products/view.php',
    'app/views/staff_performance/index.php'
];

foreach ($viewFiles as $file) {
    if (file_exists($file)) {
        echo "Processing: $file\n";
        
        $content = file_get_contents($file);
        
        // Fix the opening structure
        $content = preg_replace(
            '/(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/header\.php\'; \?>)\s*(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/left\.php\'; \?>)\s*(<main class="main-content">)/s',
            '$1' . "\n\n    <div class=\"content-wrapper\">\n        " . '$2' . "\n\n        <main class=\"content-area\">",
            $content
        );
        
        // Fix alternative opening structure
        $content = preg_replace(
            '/(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/header\.php\'; \?>)\s*(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/left\.php\'; \?>)\s*(<div class="container-fluid">)/s',
            '$1' . "\n\n    <div class=\"content-wrapper\">\n        " . '$2' . "\n\n        <main class=\"content-area\">\n            " . '$3',
            $content
        );
        
        // Fix closing structure
        $content = preg_replace(
            '/(<\/div>\s*<\/main>)\s*(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/footer\.php\'; \?>)/s',
            "            </div>\n        </main>\n\n" . '$2',
            $content
        );
        
        // Fix alternative closing structure
        $content = preg_replace(
            '/(<\/div>)\s*(<\?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/footer\.php\'; \?>)$/s',
            "            </div>\n        </main>\n\n" . '$2',
            $content
        );
        
        // Ensure proper container structure
        if (strpos($content, '<div class="container-fluid">') !== false && strpos($content, '<main class="content-area">') !== false) {
            // Make sure container-fluid is inside content-area
            $content = str_replace(
                '<main class="content-area">',
                '<main class="content-area">
            <div class="container-fluid">',
                $content
            );
            
            // Remove duplicate container-fluid
            $content = preg_replace(
                '/(<main class="content-area">\s*<div class="container-fluid">\s*)<div class="container-fluid">/s',
                '$1',
                $content
            );
        }
        
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    } else {
        echo "File not found: $file\n";
    }
}

echo "\nNavigation layout fix completed!\n";
echo "Please test the navigation menu to ensure all items are visible.\n";
?>