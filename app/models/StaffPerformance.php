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

// app/models/StaffPerformance.php

class StaffPerformance
{
    protected $conn;
    protected $table = 'phpcrm_staff_performance';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllStaff(): array
    {
        $sql = "SELECT id, name FROM phpcrm_staff WHERE status = 1 ORDER BY name ASC";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            return [];
        }
        
        $staff = [];
        while ($row = $result->fetch_assoc()) {
            $staff[] = $row;
        }
        return $staff;
    }

    public function getPerformance(int $staffId, int $month, int $year): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE staff_id = ? AND month = ? AND year = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $staffId, $month, $year);
        $stmt->execute();
        $result = $stmt->get_result();
        $performance = $result->fetch_assoc();
        $stmt->close();
        return $performance ?: null;
    }

    public function getAllStaffPerformance(int $month, int $year): array
    {
        $sql = "SELECT sp.*, s.name AS staff_name
                FROM {$this->table} sp
                LEFT JOIN phpcrm_staff s ON s.id = sp.staff_id
                WHERE sp.month = ? AND sp.year = ?
                ORDER BY sp.total_amount DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $month, $year);
        $stmt->execute();
        $result = $stmt->get_result();
        $performance = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $performance;
    }

    public function updatePerformance(int $staffId, int $month, int $year): bool
    {
        // Calculate performance from customer_products table
        $sql = "SELECT 
                    p.product_type,
                    COUNT(*) as count,
                    SUM(cp.amount) as amount
                FROM phpcrm_customer_products cp
                LEFT JOIN phpcrm_products p ON p.id = cp.product_id
                WHERE cp.staff_id = ? 
                AND MONTH(cp.created_at) = ? 
                AND YEAR(cp.created_at) = ?
                GROUP BY p.product_type";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $staffId, $month, $year);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $performance = [
            'fd_count' => 0, 'fd_amount' => 0.0,
            'gd_count' => 0, 'gd_amount' => 0.0,
            'mini_invest_count' => 0, 'mini_invest_amount' => 0.0,
            'gold_loan_count' => 0, 'gold_loan_amount' => 0.0,
            'business_loan_count' => 0, 'business_loan_amount' => 0.0
        ];
        
        while ($row = $result->fetch_assoc()) {
            switch ($row['product_type']) {
                case 'fixed_deposit':
                    $performance['fd_count'] = (int)$row['count'];
                    $performance['fd_amount'] = (float)($row['amount'] ?? 0);
                    break;
                case 'gold_deposit':
                    $performance['gd_count'] = (int)$row['count'];
                    $performance['gd_amount'] = (float)($row['amount'] ?? 0);
                    break;
                case 'mini_investment':
                    $performance['mini_invest_count'] = (int)$row['count'];
                    $performance['mini_invest_amount'] = (float)($row['amount'] ?? 0);
                    break;
                case 'gold_loan':
                case 'karshika_vaipa':
                case 'fixed_gold_loan':
                    $performance['gold_loan_count'] += (int)$row['count'];
                    $performance['gold_loan_amount'] += (float)($row['amount'] ?? 0);
                    break;
                case 'business_loan':
                    $performance['business_loan_count'] = (int)$row['count'];
                    $performance['business_loan_amount'] = (float)($row['amount'] ?? 0);
                    break;
            }
        }
        $stmt->close();
        
        $performance['total_applications'] = $performance['fd_count'] + $performance['gd_count'] + 
                                           $performance['mini_invest_count'] + $performance['gold_loan_count'] + 
                                           $performance['business_loan_count'];
        $performance['total_amount'] = (float)($performance['fd_amount'] + $performance['gd_amount'] + 
                                     $performance['mini_invest_amount'] + $performance['gold_loan_amount'] + 
                                     $performance['business_loan_amount']);
        
        // Insert or update performance record
        $existingSql = "SELECT id FROM {$this->table} WHERE staff_id = ? AND month = ? AND year = ? LIMIT 1";
        $existingStmt = $this->conn->prepare($existingSql);
        $existingStmt->bind_param('iii', $staffId, $month, $year);
        $existingStmt->execute();
        $existingResult = $existingStmt->get_result();
        $exists = $existingResult->fetch_assoc();
        $existingStmt->close();
        
        if ($exists) {
            // Update existing record
            $updateSql = "UPDATE {$this->table} SET 
                         fd_count = ?, fd_amount = ?, gd_count = ?, gd_amount = ?,
                         mini_invest_count = ?, mini_invest_amount = ?, gold_loan_count = ?, gold_loan_amount = ?,
                         business_loan_count = ?, business_loan_amount = ?, total_applications = ?, total_amount = ?,
                         updated_at = NOW()
                         WHERE staff_id = ? AND month = ? AND year = ?";
            
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->bind_param(
                'ididididididiii',
                $performance['fd_count'], $performance['fd_amount'],
                $performance['gd_count'], $performance['gd_amount'],
                $performance['mini_invest_count'], $performance['mini_invest_amount'],
                $performance['gold_loan_count'], $performance['gold_loan_amount'],
                $performance['business_loan_count'], $performance['business_loan_amount'],
                $performance['total_applications'], $performance['total_amount'],
                $staffId, $month, $year
            );
            $result = $updateStmt->execute();
            $updateStmt->close();
        } else {
            // Insert new record
            $insertSql = "INSERT INTO {$this->table} 
                         (staff_id, month, year, fd_count, fd_amount, gd_count, gd_amount,
                          mini_invest_count, mini_invest_amount, gold_loan_count, gold_loan_amount,
                          business_loan_count, business_loan_amount, total_applications, total_amount)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $insertStmt = $this->conn->prepare($insertSql);
            $insertStmt->bind_param(
                'iiidididididiid',
                $staffId, $month, $year,
                $performance['fd_count'], $performance['fd_amount'],
                $performance['gd_count'], $performance['gd_amount'],
                $performance['mini_invest_count'], $performance['mini_invest_amount'],
                $performance['gold_loan_count'], $performance['gold_loan_amount'],
                $performance['business_loan_count'], $performance['business_loan_amount'],
                $performance['total_applications'], $performance['total_amount']
            );
            $result = $insertStmt->execute();
            $insertStmt->close();
        }
        
        return $result;
    }

    public function getTopPerformers(int $month, int $year, int $limit = 10): array
    {
        $sql = "SELECT sp.*, s.name AS staff_name
                FROM {$this->table} sp
                LEFT JOIN phpcrm_staff s ON s.id = sp.staff_id
                WHERE sp.month = ? AND sp.year = ?
                ORDER BY sp.total_amount DESC
                LIMIT ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $month, $year, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $performers = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $performers;
    }
}