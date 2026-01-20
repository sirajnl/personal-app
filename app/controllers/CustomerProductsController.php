<?php
/* 
=======================================================================
 PHPCRM — Open Source CRM Software
 Version: 8.1
 License: MIT Open Source License
 Developed & Maintained By: PHPCRM (https://www.phpcrm.com)
 
 Description:
 PHPCRM is an open-source Customer Relationship Management system 
 designed for businesses of all sizes to manage Leads, Customers, 
 Follow-ups, Tasks, Notes and Sales Operations with simplicity and speed.

 Features Included in Open Source Edition:
 - Customer Management
 - Lead Management
 - Tasks / Follow-ups
 - Notes & Activity Tracking
 - Dashboard with KPIs
 - Change Password & Secure Login

 This software is open for modification and extension. 
 You are free to customize, improve and commercially use it without fees
 as long as copyright notice remains preserved.

 Community Contribution:
 We welcome developers to contribute improvements, fixes and new modules.
 Visit our website for documentation, updates and support.

 Website: https://www.phpcrm.com
 Last Update: 29-11-2025
=======================================================================
*/

// app/controllers/CustomerProductsController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/CustomerProduct.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/StaffPerformance.php';

class CustomerProductsController extends Controller
{
    protected $customerProduct;
    protected $customer;
    protected $product;
    protected $staffPerformance;

    public function __construct($conn)
    {
        parent::__construct($conn);
        $this->customerProduct = new CustomerProduct($conn);
        $this->customer = new Customer($conn);
        $this->product = new Product($conn);
        $this->staffPerformance = new StaffPerformance($conn);

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index()
    {
        $applications = $this->customerProduct->all();
        $stats = $this->customerProduct->getStatsByProductType();
        
        $successMsg = $_SESSION['application_success'] ?? '';
        $errorMsg = $_SESSION['application_error'] ?? '';
        unset($_SESSION['application_success'], $_SESSION['application_error']);

        $this->view('customer_products/index', [
            'applications' => $applications,
            'stats' => $stats,
            'successMsg' => $successMsg,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function create()
    {
        $customers = $this->customer->all();
        $products = $this->product->all();
        $productTypes = $this->product->getProductTypes();
        $staffList = $this->staffPerformance->getAllStaff();
        
        $errorMsg = $_SESSION['add_application_error'] ?? '';
        $successMsg = $_SESSION['add_application_success'] ?? '';
        $old = $_SESSION['add_application_old'] ?? [];
        unset($_SESSION['add_application_error'], $_SESSION['add_application_success'], $_SESSION['add_application_old']);

        $this->view('customer_products/create', [
            'customers' => $customers,
            'products' => $products,
            'productTypes' => $productTypes,
            'staffList' => $staffList,
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
            'old' => $old,
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('customer_products.php?a=create');
        }

        $customerId = (int)($_POST['customer_id'] ?? 0);
        $productId = (int)($_POST['product_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);

        // Validation
        if ($customerId <= 0 || $productId <= 0 || $amount <= 0) {
            $_SESSION['add_application_error'] = 'Customer, product, and amount are required.';
            $_SESSION['add_application_old'] = $_POST;
            $this->redirect('customer_products.php?a=create');
        }

        // Get product details for calculations
        $product = $this->product->find($productId);
        if (!$product) {
            $_SESSION['add_application_error'] = 'Invalid product selected.';
            $_SESSION['add_application_old'] = $_POST;
            $this->redirect('customer_products.php?a=create');
        }

        // Calculate values based on product type
        $goldWeight = !empty($_POST['gold_weight_grams']) ? (float)$_POST['gold_weight_grams'] : null;
        $interestAmount = 0;
        $processingFee = 0;
        $totalReturnAmount = $amount;
        $endDate = null;

        // Calculate based on product type
        switch ($product['product_type']) {
            case 'gold_deposit':
                if ($product['profit_percentage']) {
                    $interestAmount = ($amount * $product['profit_percentage']) / 100;
                    $totalReturnAmount = $amount + $interestAmount;
                }
                if ($product['duration_months']) {
                    $endDate = date('Y-m-d', strtotime('+' . $product['duration_months'] . ' months'));
                }
                break;
                
            case 'fixed_deposit':
                if ($product['profit_percentage']) {
                    $interestAmount = ($amount * $product['profit_percentage']) / 100;
                    $totalReturnAmount = $amount + $interestAmount;
                }
                if ($product['duration_months']) {
                    $endDate = date('Y-m-d', strtotime('+' . $product['duration_months'] . ' months'));
                }
                break;
                
            case 'gold_loan':
            case 'karshika_vaipa':
            case 'fixed_gold_loan':
                if ($product['interest_rate']) {
                    $interestAmount = ($amount * $product['interest_rate']) / 100;
                }
                if ($product['processing_fee_percentage']) {
                    $processingFee = ($amount * $product['processing_fee_percentage']) / 100;
                }
                if ($product['duration_months']) {
                    $endDate = date('Y-m-d', strtotime('+' . $product['duration_months'] . ' months'));
                }
                break;
                
            case 'business_loan':
                $interestAmount = $product['interest_rate'] ? ($amount * $product['interest_rate']) / 100 : 0;
                if ($product['duration_days']) {
                    $endDate = date('Y-m-d', strtotime('+' . $product['duration_days'] . ' days'));
                }
                break;
                
            case 'mini_investment':
                if ($product['profit_percentage']) {
                    $totalReturnAmount = ($amount * $product['profit_percentage']) / 100;
                }
                if ($product['duration_months']) {
                    $endDate = date('Y-m-d', strtotime('+' . $product['duration_months'] . ' months'));
                }
                break;
        }

        $data = [
            'customer_id' => $customerId,
            'product_id' => $productId,
            'staff_id' => (int)($_POST['staff_id'] ?? $_SESSION['user_id']),
            'application_number' => $this->customerProduct->generateApplicationNumber(),
            'amount' => $amount,
            'gold_weight_grams' => $goldWeight,
            'interest_amount' => $interestAmount,
            'processing_fee' => $processingFee,
            'emi_amount' => $product['emi_amount'] ?? null,
            'total_return_amount' => $totalReturnAmount,
            'start_date' => date('Y-m-d'),
            'end_date' => $endDate,
            'status' => 'active',
            'documents_submitted' => trim($_POST['documents_submitted'] ?? ''),
            'notes' => trim($_POST['notes'] ?? ''),
        ];

        if ($this->customerProduct->create($data)) {
            // Update staff performance for the staff member who created this application
            $staffId = $data['staff_id'];
            $this->staffPerformance->updatePerformance($staffId, date('n'), date('Y'));
            
            $_SESSION['application_success'] = 'Application created successfully. Application Number: ' . $data['application_number'];
            $this->redirect('customer_products.php');
        } else {
            $_SESSION['add_application_error'] = 'Failed to create application. Please try again.';
            $_SESSION['add_application_old'] = $_POST;
            $this->redirect('customer_products.php?a=create');
        }
    }

    public function viewApplication()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['application_error'] = 'Invalid application ID.';
            $this->redirect('customer_products.php');
        }

        $application = $this->customerProduct->find($id);
        if (!$application) {
            $_SESSION['application_error'] = 'Application not found.';
            $this->redirect('customer_products.php');
        }

        $this->view('customer_products/view', [
            'application' => $application,
        ]);
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['application_error'] = 'Invalid application ID.';
            $this->redirect('customer_products.php');
        }

        $application = $this->customerProduct->find($id);
        if (!$application) {
            $_SESSION['application_error'] = 'Application not found.';
            $this->redirect('customer_products.php');
        }

        $errorMsg = $_SESSION['edit_application_error'] ?? '';
        $successMsg = $_SESSION['edit_application_success'] ?? '';
        unset($_SESSION['edit_application_error'], $_SESSION['edit_application_success']);

        $this->view('customer_products/edit', [
            'application' => $application,
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('customer_products.php');
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['application_error'] = 'Invalid application ID.';
            $this->redirect('customer_products.php');
        }

        $data = [
            'amount' => (float)($_POST['amount'] ?? 0),
            'gold_weight_grams' => !empty($_POST['gold_weight_grams']) ? (float)$_POST['gold_weight_grams'] : null,
            'interest_amount' => (float)($_POST['interest_amount'] ?? 0),
            'processing_fee' => (float)($_POST['processing_fee'] ?? 0),
            'emi_amount' => !empty($_POST['emi_amount']) ? (float)$_POST['emi_amount'] : null,
            'total_return_amount' => (float)($_POST['total_return_amount'] ?? 0),
            'start_date' => trim($_POST['start_date'] ?? ''),
            'end_date' => !empty($_POST['end_date']) ? trim($_POST['end_date']) : null,
            'status' => trim($_POST['status'] ?? 'active'),
            'documents_submitted' => trim($_POST['documents_submitted'] ?? ''),
            'notes' => trim($_POST['notes'] ?? ''),
        ];

        if ($this->customerProduct->update($id, $data)) {
            $_SESSION['application_success'] = 'Application updated successfully.';
            $this->redirect('customer_products.php');
        } else {
            $_SESSION['edit_application_error'] = 'Failed to update application. Please try again.';
            $this->redirect('customer_products.php?a=edit&id=' . $id);
        }
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['application_error'] = 'Invalid application ID.';
            $this->redirect('customer_products.php');
        }

        if ($this->customerProduct->delete($id)) {
            $_SESSION['application_success'] = 'Application deleted successfully.';
        } else {
            $_SESSION['application_error'] = 'Failed to delete application. Please try again.';
        }

        $this->redirect('customer_products.php');
    }
}