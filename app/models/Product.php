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

// app/models/Product.php

class Product
{
    protected $conn;
    protected $table = 'phpcrm_products';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all(): array
    {
        // Debug: Check if connection exists
        if (!$this->conn) {
            throw new Exception("Database connection is null");
        }
        
        if (mysqli_connect_errno()) {
            throw new Exception("Database connection error: " . mysqli_connect_error());
        }
        
        $sql = "SELECT * FROM {$this->table} ORDER BY product_type, product_name";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByType(string $type): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE product_type = ? AND status = 'active' ORDER BY product_name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $type);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $products;
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
        return $product ?: null;
    }

    public function getProductTypes(): array
    {
        return [
            'gold_deposit' => 'Gold Deposit',
            'fixed_deposit' => 'Fixed Deposit',
            'gold_loan' => 'Gold Loan',
            'karshika_vaipa' => 'Karshika Vaipa',
            'fixed_gold_loan' => 'Fixed Gold Loan',
            'business_loan' => 'Business Loan',
            'mini_investment' => 'Mini Investment'
        ];
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} 
                (product_name, product_type, rate_per_gram, interest_rate, profit_percentage, 
                 duration_months, duration_days, processing_fee_percentage, loan_percentage, 
                 minimum_amount, maximum_amount, emi_amount, fine_per_day, documents_required, 
                 description, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'ssdddiidddddsss',
            $data['product_name'],
            $data['product_type'],
            $data['rate_per_gram'],
            $data['interest_rate'],
            $data['profit_percentage'],
            $data['duration_months'],
            $data['duration_days'],
            $data['processing_fee_percentage'],
            $data['loan_percentage'],
            $data['minimum_amount'],
            $data['maximum_amount'],
            $data['emi_amount'],
            $data['fine_per_day'],
            $data['documents_required'],
            $data['description'],
            $data['status']
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET 
                product_name = ?, product_type = ?, rate_per_gram = ?, interest_rate = ?, 
                profit_percentage = ?, duration_months = ?, duration_days = ?, 
                processing_fee_percentage = ?, loan_percentage = ?, minimum_amount = ?, 
                maximum_amount = ?, emi_amount = ?, fine_per_day = ?, documents_required = ?, 
                description = ?, status = ?, updated_at = NOW()
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'ssdddiidddddssssi',
            $data['product_name'],
            $data['product_type'],
            $data['rate_per_gram'],
            $data['interest_rate'],
            $data['profit_percentage'],
            $data['duration_months'],
            $data['duration_days'],
            $data['processing_fee_percentage'],
            $data['loan_percentage'],
            $data['minimum_amount'],
            $data['maximum_amount'],
            $data['emi_amount'],
            $data['fine_per_day'],
            $data['documents_required'],
            $data['description'],
            $data['status'],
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
}