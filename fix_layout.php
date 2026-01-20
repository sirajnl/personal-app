<?php
// Script to fix layout structure in all view files

$viewFiles = [
    'app/views/customers/index.php',
    'app/views/customers/edit.php',
    'app/views/customers/followups.php',
    'app/views/dashboard/index.php',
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
        
        // Fix the opening structure
        $content = str_replace(
            ['<div class="container-fluid">
  <div class="row">

    <?php include __DIR__ . \'/../../includes/left.php\'; ?>

    <main class="col-md-10 ms-sm-auto content-area">',
             '<div class="container-fluid">
    <div class="row">
        <?php include __DIR__ . \'/../../includes/left.php\'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">'],
            ['<?php include __DIR__ . \'/../../includes/left.php\'; ?>

    <!-- Main Content -->
    <main class="content-area">'],
            $content
        );
        
        // Fix the closing structure
        $content = str_replace(
            ['    </main>
  </div>
</div>',
             '</div>

<?php include __DIR__ . \'/../../includes/footer.php\'; ?>'],
            ['    </main>

  </div> <!-- End content-wrapper -->

<?php include __DIR__ . \'/../../includes/footer.php\'; ?>'],
            $content
        );
        
        file_put_contents($file, $content);
        echo "Fixed: $file\n";
    }
}

echo "Layout fixes completed!\n";
?>