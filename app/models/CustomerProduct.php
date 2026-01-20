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

// app/models/CustomerProduct.php

class CustomerProduct
{
    protected $conn;
    protected $table = 'phpcrm_customer_products';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all(): array
    {
        $sql = "SELECT cp.*, c.name AS customer_name, p.product_name, u.full_name AS staff_name
                FROM {$this->table} cp
                LEFT JOIN phpcrm_customers c ON c.id = cp.customer_id
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                LEFT JOIN phpcrm_users u ON u.id = cp.staff_id
                ORDER BY cp.created_at DESC";
        
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getByCustomer(int $customerId): array
    {
        $sql = "SELECT cp.*, p.product_name, p.product_type, u.full_name AS staff_name
                FROM {$this->table} cp
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                LEFT JOIN phpcrm_users u ON u.id = cp.staff_id
                WHERE cp.customer_id = ?
                ORDER BY cp.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $products;
    }

    public function getByStaff(int $staffId): array
    {
        $sql = "SELECT cp.*, c.name AS customer_name, p.product_name, p.product_type
                FROM {$this->table} cp
                LEFT JOIN phpcrm_customers c ON c.id = cp.customer_id
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                WHERE cp.staff_id = ?
                ORDER BY cp.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $staffId);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $products;
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT cp.*, c.name AS customer_name, p.product_name, p.product_type, u.full_name AS staff_name
                FROM {$this->table} cp
                LEFT JOIN phpcrm_customers c ON c.id = cp.customer_id
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                LEFT JOIN phpcrm_users u ON u.id = cp.staff_id
                WHERE cp.id = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
        return $product ?: null;
    }

    public function generateApplicationNumber(): string
    {
        $prefix = 'APP-' . date('Y');
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE application_number LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $pattern = $prefix . '%';
        $stmt->bind_param('s', $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        $count = $row['count'] + 1;
        return $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} 
                (customer_id, product_id, staff_id, application_number, amount, gold_weight_grams, 
                 interest_amount, processing_fee, emi_amount, total_return_amount, start_date, 
                 end_date, status, documents_submitted, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'iiisdddddsssss',
            $data['customer_id'],
            $data['product_id'],
            $data['staff_id'],
            $data['application_number'],
            $data['amount'],
            $data['gold_weight_grams'],
            $data['interest_amount'],
            $data['processing_fee'],
            $data['emi_amount'],
            $data['total_return_amount'],
            $data['start_date'],
            $data['end_date'],
            $data['status'],
            $data['documents_submitted'],
            $data['notes']
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET 
                amount = ?, gold_weight_grams = ?, interest_amount = ?, processing_fee = ?, 
                emi_amount = ?, total_return_amount = ?, start_date = ?, end_date = ?, 
                status = ?, documents_submitted = ?, notes = ?, updated_at = NOW()
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'dddddssssssi',
            $data['amount'],
            $data['gold_weight_grams'],
            $data['interest_amount'],
            $data['processing_fee'],
            $data['emi_amount'],
            $data['total_return_amount'],
            $data['start_date'],
            $data['end_date'],
            $data['status'],
            $data['documents_submitted'],
            $data['notes'],
            $id
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getStatsByProductType(): array
    {
        $sql = "SELECT p.product_type, COUNT(*) as count, SUM(cp.amount) as total_amount
                FROM {$this->table} cp
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                WHERE cp.status = 'active'
                GROUP BY p.product_type";
        
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}