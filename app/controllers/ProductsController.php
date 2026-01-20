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

// app/controllers/ProductsController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class ProductsController extends Controller
{
    protected $product;

    public function __construct($conn)
    {
        parent::__construct($conn);
        $this->product = new Product($conn);

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index()
    {
        $products = $this->product->all();
        $productTypes = $this->product->getProductTypes();
        
        $successMsg = $_SESSION['product_success'] ?? '';
        $errorMsg = $_SESSION['product_error'] ?? '';
        unset($_SESSION['product_success'], $_SESSION['product_error']);

        $this->view('products/index', [
            'products' => $products,
            'productTypes' => $productTypes,
            'successMsg' => $successMsg,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function create()
    {
        $productTypes = $this->product->getProductTypes();
        $errorMsg = $_SESSION['add_product_error'] ?? '';
        $successMsg = $_SESSION['add_product_success'] ?? '';
        $old = $_SESSION['add_product_old'] ?? [];
        unset($_SESSION['add_product_error'], $_SESSION['add_product_success'], $_SESSION['add_product_old']);

        $this->view('products/create', [
            'productTypes' => $productTypes,
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
            'old' => $old,
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('products.php?a=create');
        }

        $data = [
            'product_name' => trim($_POST['product_name'] ?? ''),
            'product_type' => trim($_POST['product_type'] ?? ''),
            'rate_per_gram' => !empty($_POST['rate_per_gram']) ? (float)$_POST['rate_per_gram'] : null,
            'interest_rate' => !empty($_POST['interest_rate']) ? (float)$_POST['interest_rate'] : 0,
            'profit_percentage' => !empty($_POST['profit_percentage']) ? (float)$_POST['profit_percentage'] : null,
            'duration_months' => !empty($_POST['duration_months']) ? (int)$_POST['duration_months'] : null,
            'duration_days' => !empty($_POST['duration_days']) ? (int)$_POST['duration_days'] : null,
            'processing_fee_percentage' => !empty($_POST['processing_fee_percentage']) ? (float)$_POST['processing_fee_percentage'] : null,
            'loan_percentage' => !empty($_POST['loan_percentage']) ? (float)$_POST['loan_percentage'] : null,
            'minimum_amount' => !empty($_POST['minimum_amount']) ? (float)$_POST['minimum_amount'] : null,
            'maximum_amount' => !empty($_POST['maximum_amount']) ? (float)$_POST['maximum_amount'] : null,
            'emi_amount' => !empty($_POST['emi_amount']) ? (float)$_POST['emi_amount'] : null,
            'fine_per_day' => !empty($_POST['fine_per_day']) ? (float)$_POST['fine_per_day'] : null,
            'documents_required' => trim($_POST['documents_required'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status' => trim($_POST['status'] ?? 'active'),
        ];

        // Validation
        if (empty($data['product_name']) || empty($data['product_type'])) {
            $_SESSION['add_product_error'] = 'Product name and type are required.';
            $_SESSION['add_product_old'] = $_POST;
            $this->redirect('products.php?a=create');
        }

        if ($this->product->create($data)) {
            $_SESSION['product_success'] = 'Product added successfully.';
            $this->redirect('products.php');
        } else {
            $_SESSION['add_product_error'] = 'Failed to add product. Please try again.';
            $_SESSION['add_product_old'] = $_POST;
            $this->redirect('products.php?a=create');
        }
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['product_error'] = 'Invalid product ID.';
            $this->redirect('products.php');
        }

        $product = $this->product->find($id);
        if (!$product) {
            $_SESSION['product_error'] = 'Product not found.';
            $this->redirect('products.php');
        }

        $productTypes = $this->product->getProductTypes();
        $errorMsg = $_SESSION['edit_product_error'] ?? '';
        $successMsg = $_SESSION['edit_product_success'] ?? '';
        unset($_SESSION['edit_product_error'], $_SESSION['edit_product_success']);

        $this->view('products/edit', [
            'product' => $product,
            'productTypes' => $productTypes,
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('products.php');
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['product_error'] = 'Invalid product ID.';
            $this->redirect('products.php');
        }

        $data = [
            'product_name' => trim($_POST['product_name'] ?? ''),
            'product_type' => trim($_POST['product_type'] ?? ''),
            'rate_per_gram' => !empty($_POST['rate_per_gram']) ? (float)$_POST['rate_per_gram'] : null,
            'interest_rate' => !empty($_POST['interest_rate']) ? (float)$_POST['interest_rate'] : 0,
            'profit_percentage' => !empty($_POST['profit_percentage']) ? (float)$_POST['profit_percentage'] : null,
            'duration_months' => !empty($_POST['duration_months']) ? (int)$_POST['duration_months'] : null,
            'duration_days' => !empty($_POST['duration_days']) ? (int)$_POST['duration_days'] : null,
            'processing_fee_percentage' => !empty($_POST['processing_fee_percentage']) ? (float)$_POST['processing_fee_percentage'] : null,
            'loan_percentage' => !empty($_POST['loan_percentage']) ? (float)$_POST['loan_percentage'] : null,
            'minimum_amount' => !empty($_POST['minimum_amount']) ? (float)$_POST['minimum_amount'] : null,
            'maximum_amount' => !empty($_POST['maximum_amount']) ? (float)$_POST['maximum_amount'] : null,
            'emi_amount' => !empty($_POST['emi_amount']) ? (float)$_POST['emi_amount'] : null,
            'fine_per_day' => !empty($_POST['fine_per_day']) ? (float)$_POST['fine_per_day'] : null,
            'documents_required' => trim($_POST['documents_required'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status' => trim($_POST['status'] ?? 'active'),
        ];

        // Validation
        if (empty($data['product_name']) || empty($data['product_type'])) {
            $_SESSION['edit_product_error'] = 'Product name and type are required.';
            $this->redirect('products.php?a=edit&id=' . $id);
        }

        if ($this->product->update($id, $data)) {
            $_SESSION['product_success'] = 'Product updated successfully.';
            $this->redirect('products.php');
        } else {
            $_SESSION['edit_product_error'] = 'Failed to update product. Please try again.';
            $this->redirect('products.php?a=edit&id=' . $id);
        }
    }

    public function viewProduct()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['product_error'] = 'Invalid product ID.';
            $this->redirect('products.php');
        }

        $product = $this->product->find($id);
        if (!$product) {
            $_SESSION['product_error'] = 'Product not found.';
            $this->redirect('products.php');
        }

        $productTypes = $this->product->getProductTypes();

        parent::view('products/view', [
            'product' => $product,
            'productTypes' => $productTypes,
        ]);
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['product_error'] = 'Invalid product ID.';
            $this->redirect('products.php');
        }

        if ($this->product->delete($id)) {
            $_SESSION['product_success'] = 'Product deleted successfully.';
        } else {
            $_SESSION['product_error'] = 'Failed to delete product. Please try again.';
        }

        $this->redirect('products.php');
    }
}