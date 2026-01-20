<?php
// Script to fix all view files to use the correct layout structure

echo "Fixing all layout files...\n";

$viewFiles = [
    'app/views/dashboard/index.php',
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
        $content = file_get_contents($file);
        $originalContent = $content;
        
        // Fix opening structure - remove old Bootstrap grid
        $content = preg_replace(
            '/(<div class="container-fluid">\s*<div class="row">\s*<?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/left\.php\'; \?>\s*<main class="col-md-\d+ ms-sm-auto content-area">)/s',
            '<?php include __DIR__ . \'/../../includes/left.php\'; ?>' . "\n\n" . '    <!-- Main Content -->' . "\n" . '    <main class="content-area">',
            $content
        );
        
        // Fix closing structure
        $content = preg_replace(
            '/(\s*<\/main>\s*<\/div>\s*<\/div>\s*<?php include __DIR__ \. \'\/\.\.\/\.\.\/includes\/footer\.php\'; \?>)/s',
            "\n\n" . '    </main>' . "\n\n" . '  </div> <!-- End content-wrapper -->' . "\n\n" . '<?php include __DIR__ . \'/../../includes/footer.php\'; ?>',
            $content
        );
        
        // Fix margin classes (mt-4 mb-3 -> mb-4)
        $content = str_replace('mt-4 mb-3', 'mb-4', $content);
        
        // Only write if content changed
        if ($content !== $originalContent) {
            file_put_contents($file, $content);
            echo "Fixed: $file\n";
        } else {
            echo "Already correct: $file\n";
        }
    } else {
        echo "Not found: $file\n";
    }
}

echo "\nLayout fixes completed!\n";
echo "Test the navigation at: http://localhost/nl/test_nav_layout.php\n";
?>