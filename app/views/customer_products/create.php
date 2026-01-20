<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php include __DIR__ . '/../../includes/left.php'; ?>

<main class="main-content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">New Customer Application</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="customer_products.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Applications
                </a>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form Container -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-earmark-text"></i> Application Information
                        </h5>
                    </div>
                    <div class="card-body">
                    <form method="POST" action="customer_products.php?a=store">
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer *</label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= $customer['id'] ?>" <?= ($old['customer_id'] ?? '') == $customer['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($customer['name']) ?> - <?= htmlspecialchars($customer['email']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="staff_id" class="form-label">Staff Member *</label>
                            <select class="form-select" id="staff_id" name="staff_id" required>
                                <option value="">Select Staff Member</option>
                                <?php foreach ($staffList as $staff): ?>
                                    <option value="<?= $staff['id'] ?>" <?= ($old['staff_id'] ?? '') == $staff['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($staff['name']) ?><?= !empty($staff['role']) ? ' - ' . htmlspecialchars($staff['role']) : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Select the staff member handling this application</div>
                        </div>

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Product *</label>
                            <select class="form-select" id="product_id" name="product_id" required>
                                <option value="">Select Product</option>
                                <?php 
                                $currentType = '';
                                foreach ($products as $product): 
                                    if ($product['product_type'] !== $currentType) {
                                        if ($currentType !== '') echo '</optgroup>';
                                        $currentType = $product['product_type'];
                                        echo '<optgroup label="' . ($productTypes[$currentType] ?? $currentType) . '">';
                                    }
                                ?>
                                    <option value="<?= $product['id'] ?>" 
                                            data-type="<?= $product['product_type'] ?>"
                                            data-rate="<?= $product['rate_per_gram'] ?>"
                                            data-interest="<?= $product['interest_rate'] ?>"
                                            data-profit="<?= $product['profit_percentage'] ?>"
                                            <?= ($old['product_id'] ?? '') == $product['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                        <?php if ($product['rate_per_gram']): ?>
                                            - ₹<?= number_format($product['rate_per_gram'], 2) ?>/g
                                        <?php endif; ?>
                                        <?php if ($product['interest_rate']): ?>
                                            - <?= $product['interest_rate'] ?>% interest
                                        <?php endif; ?>
                                        <?php if ($product['profit_percentage']): ?>
                                            - <?= $product['profit_percentage'] ?>% profit
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                                <?php if ($currentType !== '') echo '</optgroup>'; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount (₹) *</label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" 
                                   value="<?= htmlspecialchars($old['amount'] ?? '') ?>" required>
                        </div>

                        <!-- Dynamic Fields Container -->
                        <div id="dynamic-fields">
                            <!-- Gold Weight Field - For gold-related products -->
                            <div class="mb-3 product-field" id="gold_weight_field" style="display: none;">
                                <label for="gold_weight_grams" class="form-label">Gold Weight (grams) *</label>
                                <input type="number" step="0.001" class="form-control" id="gold_weight_grams" name="gold_weight_grams" 
                                       value="<?= htmlspecialchars($old['gold_weight_grams'] ?? '') ?>">
                                <div class="form-text">Enter the weight of gold in grams</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="documents_submitted" class="form-label">Documents Submitted</label>
                            <textarea class="form-control" id="documents_submitted" name="documents_submitted" rows="3"><?= htmlspecialchars($old['documents_submitted'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($old['notes'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Create Application
                            </button>
                            <a href="customer_products.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card bg-light">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-info-circle"></i> Product Information
                        </h6>
                    </div>
                    <div class="card-body" id="product-info">
                        <p class="text-muted">Select a product to see details</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('product_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const infoDiv = document.getElementById('product-info');
    const goldWeightField = document.getElementById('gold_weight_field');
    const goldWeightInput = document.getElementById('gold_weight_grams');
    
    // Hide all dynamic fields first
    document.querySelectorAll('.product-field').forEach(field => {
        field.style.display = 'none';
        const input = field.querySelector('input, select, textarea');
        if (input) input.required = false;
    });
    
    if (selectedOption.value) {
        const type = selectedOption.dataset.type;
        const rate = selectedOption.dataset.rate;
        const interest = selectedOption.dataset.interest;
        const profit = selectedOption.dataset.profit;
        
        // Product type field mapping
        const fieldMapping = {
            'gold_deposit': ['gold_weight'],
            'fixed_deposit': [],  // Only amount and interest (interest shown in info panel)
            'gold_loan': ['gold_weight'],
            'karshika_vaipa': ['gold_weight'],
            'fixed_gold_loan': ['gold_weight'],
            'business_loan': [],  // Only amount and interest
            'mini_investment': []  // Only amount and profit
        };
        
        // Show relevant fields for selected product type
        const fieldsToShow = fieldMapping[type] || [];
        fieldsToShow.forEach(fieldName => {
            const field = document.getElementById(fieldName + '_field');
            if (field) {
                field.style.display = 'block';
                const input = field.querySelector('input, select, textarea');
                if (input) input.required = true;
            }
        });
        
        // Update product info panel
        let html = '<h6 class="text-primary">' + selectedOption.text + '</h6>';
        html += '<p class="mb-2"><strong>Type:</strong> <span class="badge bg-secondary">' + type.replace(/_/g, ' ').toUpperCase() + '</span></p>';
        
        html += '<hr class="my-2">';
        html += '<p class="mb-1"><strong>Product Details:</strong></p>';
        html += '<ul class="list-unstyled small mb-2">';
        
        // Show relevant characteristics
        if (rate && parseFloat(rate) > 0 && fieldsToShow.includes('gold_weight')) {
            html += '<li><i class="bi bi-check-circle text-success"></i> Rate: ₹' + parseFloat(rate).toFixed(2) + '/gram</li>';
        }
        if (interest && parseFloat(interest) > 0) {
            html += '<li><i class="bi bi-check-circle text-success"></i> Interest: ' + interest + '%</li>';
        }
        if (profit && parseFloat(profit) > 0) {
            html += '<li><i class="bi bi-check-circle text-success"></i> Profit: ' + profit + '%</li>';
        }
        html += '</ul>';
        
        // Show required fields
        html += '<hr class="my-2">';
        html += '<p class="mb-1"><strong>Required Fields:</strong></p>';
        html += '<ul class="list-unstyled small text-muted mb-0">';
        html += '<li><i class="bi bi-arrow-right"></i> Amount</li>';
        
        if (fieldsToShow.includes('gold_weight')) {
            html += '<li><i class="bi bi-arrow-right"></i> Gold Weight</li>';
        }
        html += '</ul>';
        
        infoDiv.innerHTML = html;
    } else {
        infoDiv.innerHTML = '<p class="text-muted">Select a product to see details and required fields</p>';
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>