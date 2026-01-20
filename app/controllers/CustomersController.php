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
// app/controllers/CustomersController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Customer.php';

class CustomersController extends Controller
{
    protected $customer;

    public function __construct($conn)
    {
        parent::__construct($conn);
        $this->customer = new Customer($conn);

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    // List customers (GET)
    public function index()
    {
        // Get filter parameters
        $leadStatus = $_GET['lead_status'] ?? '';
        $userStatus = $_GET['user_status'] ?? '';
        $search = $_GET['search'] ?? '';
        
        // Get all customers
        $customers = $this->customer->all();
        
        // Apply filters
        if ($leadStatus || $userStatus || $search) {
            $customers = array_filter($customers, function($customer) use ($leadStatus, $userStatus, $search) {
                // Filter by lead status
                if ($leadStatus && ($customer['lead_status'] ?? '') !== $leadStatus) {
                    return false;
                }
                
                // Filter by user status
                if ($userStatus && $customer['user_status'] !== $userStatus) {
                    return false;
                }
                
                // Filter by search term
                if ($search) {
                    $searchLower = strtolower($search);
                    $nameMatch = stripos($customer['name'], $search) !== false;
                    $phoneMatch = stripos($customer['phone'], $search) !== false;
                    $emailMatch = stripos($customer['email'], $search) !== false;
                    
                    if (!$nameMatch && !$phoneMatch && !$emailMatch) {
                        return false;
                    }
                }
                
                return true;
            });
        }
        
        // old view uses $users, so keep alias for backward compatibility
        $users = $customers;

        $successMsg = $_SESSION['customer_success'] ?? '';
        $errorMsg   = $_SESSION['customer_error'] ?? '';
        unset($_SESSION['customer_success'], $_SESSION['customer_error']);

        $this->view('customers/index', [
            'customers'  => $customers,
            'users'      => $users,
            'successMsg' => $successMsg,
            'errorMsg'   => $errorMsg,
        ]);
    }

    // Show add form (GET)
    public function create()
    {
        $errorMsg   = $_SESSION['add_customer_error']   ?? '';
        $successMsg = $_SESSION['add_customer_success'] ?? '';
        $old        = $_SESSION['add_customer_old']     ?? [];
        unset($_SESSION['add_customer_error'], $_SESSION['add_customer_success'], $_SESSION['add_customer_old']);

        $this->view('customers/create', [
            'errorMsg'   => $errorMsg,
            'successMsg' => $successMsg,
            'old'        => $old,
        ]);
    }

    // Handle form submit (POST)
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('customers.php?a=create');
        }

        $data = [
            'name'             => trim($_POST['name'] ?? ''),
            'phone'            => trim($_POST['phone'] ?? ''),
            'company_address'  => trim($_POST['company_address'] ?? ''),
            'user_status'      => trim($_POST['user_status'] ?? 'warm'),
        ];

        $_SESSION['add_customer_old'] = $data;

        // Validation
        if (
            !$data['name'] || !$data['phone'] ||
            !$data['company_address']
        ) {
            $_SESSION['add_customer_error'] = 'Please fill in all required fields.';
            $this->redirect('customers.php?a=create');
        }

        // Generate unique email for internal use (since email is required in DB but not in form)
        $email = strtolower(str_replace(' ', '.', $data['name'])) . '@customer.local';
        $counter = 1;
        while ($this->customer->emailExists($email)) {
            $email = strtolower(str_replace(' ', '.', $data['name'])) . $counter . '@customer.local';
            $counter++;
        }

        $insert = [
            'customer_code'  => 'CUST-' . str_pad((string)rand(1,9999), 4, '0', STR_PAD_LEFT),
            'name'           => $data['name'],
            'email'          => $email, // Auto-generated email
            'phone'          => $data['phone'],
            'address'        => $data['company_address'],
            'role'           => 'Customer', // Default role
            'lead_status'    => 'new', // Default lead status
            'user_status'    => $data['user_status'],
            'next_followup_date' => null,
            'followup_notes' => null,
        ];

        if ($this->customer->create($insert)) {
            $_SESSION['add_customer_success'] = 'Customer added successfully.';
            $_SESSION['add_customer_old'] = [];
            $this->redirect('customers.php?a=create');
        }

        $_SESSION['add_customer_error'] = 'Error inserting customer.';
        $this->redirect('customers.php?a=create');
    }
	
	
	
public function edit()
{
    $id = $_GET['id'] ?? 0;
    if (!$id) return $this->redirect('customers.php?a=index');

    $customer = $this->customer->find($id);
    if (!$customer) return $this->redirect('customers.php?a=index');

    $errorMsg   = $_SESSION['edit_customer_error'] ?? '';
    $successMsg = $_SESSION['edit_customer_success'] ?? '';
    unset($_SESSION['edit_customer_error'], $_SESSION['edit_customer_success']);

    $this->view('customers/edit', [
        'customer'   => $customer,
        'errorMsg'   => $errorMsg,
        'successMsg' => $successMsg
    ]);
}

public function viewCustomer()
{
    $id = $_GET['id'] ?? 0;
    if (!$id) return $this->redirect('customers.php?a=index');

    $customer = $this->customer->find($id);
    if (!$customer) {
        $_SESSION['customer_error'] = 'Customer not found.';
        return $this->redirect('customers.php?a=index');
    }

    $this->view('customers/view', [
        'customer' => $customer
    ]);
}
	
public function update()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return $this->redirect('customers.php?a=index');
    }

    $id = $_POST['id'] ?? 0;
    if (!$id) return $this->redirect('customers.php?a=index');

    $data = [
        'name'            => trim($_POST['name']),
        'email'           => trim($_POST['email']),
        'phone'           => trim($_POST['phone']),
        'address'         => trim($_POST['address']),
        'role'            => trim($_POST['role']),
        'lead_status'     => trim($_POST['lead_status']),
        'user_status'     => trim($_POST['user_status']),
        'next_followup_date' => trim($_POST['next_followup_date']) ?: null,
        'followup_notes'  => trim($_POST['followup_notes']),
    ];

    if ($this->customer->update($id, $data)) {
        $_SESSION['edit_customer_success'] = 'Customer updated successfully.';
    } else {
        $_SESSION['edit_customer_error'] = 'Error updating customer.';
    }

    return $this->redirect('customers.php?a=edit&id=' . $id);
}


public function delete()
{
    $id = $_GET['id'] ?? 0;
    if ($id && $this->customer->delete($id)) {
        $_SESSION['customer_success'] = 'Customer deleted successfully.';
    } else {
        $_SESSION['customer_error'] = 'Error deleting customer.';
    }
    return $this->redirect('customers.php?a=index');
}

public function followups()
{
    $upcoming = $this->customer->getUpcomingFollowups(7);
    $overdue = $this->customer->getOverdueFollowups();
    
    $this->view('customers/followups', [
        'upcoming' => $upcoming,
        'overdue' => $overdue,
    ]);
}

	
	
	
	
	
	
	
	
	
	
	
	
}
