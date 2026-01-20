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
// app/controllers/DashboardController.php

class DashboardController
{
    protected $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    protected function getSingleInt(string $sql): int
    {
        $result = $this->conn->query($sql);
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_row();
        return isset($row[0]) ? (int)$row[0] : 0;
    }

    public function index()
    {
        // Top stats
        $totalCustomers = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_customers");
        $pendingTasks   = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_tasks WHERE status = 'pending'");

        // Task-based follow-up stats (replacing old followup system)
        $overdueTasks = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_tasks WHERE followup_date < CURDATE() AND status = 'pending'");
        $todayTasksCount = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_tasks WHERE DATE(followup_date) = CURDATE() AND status = 'pending'");
        $upcomingTasks = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_tasks WHERE followup_date BETWEEN DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status = 'pending'");

        // Financial product stats
        $totalApplications = $this->getSingleInt("SELECT COUNT(*) FROM phpcrm_customer_products WHERE status = 'active'");
        $totalAmount = 0;
        $amountResult = $this->conn->query("SELECT SUM(amount) FROM phpcrm_customer_products WHERE status = 'active'");
        if ($amountResult && $row = $amountResult->fetch_row()) {
            $totalAmount = (float)($row[0] ?? 0);
        }

        // Product type statistics
        $productStats = [];
        $statsQuery = "
            SELECT p.product_type, COUNT(*) as count, SUM(cp.amount) as total_amount
            FROM phpcrm_customer_products cp
            LEFT JOIN phpcrm_products p ON p.id = cp.product_id
            WHERE cp.status = 'active'
            GROUP BY p.product_type
        ";
        if ($res = $this->conn->query($statsQuery)) {
            while ($row = $res->fetch_assoc()) {
                $productStats[] = $row;
            }
            $res->free();
        }

        // Today's tasks
        $todayTasks = [];
        $sqlToday = "
            SELECT t.*, c.name AS customer_name
            FROM phpcrm_tasks t
            LEFT JOIN phpcrm_customers c ON c.id = t.customer_id
            WHERE DATE(t.followup_date) = CURDATE()
            ORDER BY t.followup_date ASC
        ";
        if ($res = $this->conn->query($sqlToday)) {
            while ($row = $res->fetch_assoc()) {
                $todayTasks[] = $row;
            }
            $res->free();
        }

        // Recent applications
        $recentApplications = [];
        $sqlApplications = "
            SELECT cp.*, c.name AS customer_name, p.product_name
            FROM phpcrm_customer_products cp
            LEFT JOIN phpcrm_customers c ON c.id = cp.customer_id
            LEFT JOIN phpcrm_products p ON p.id = cp.product_id
            ORDER BY cp.created_at DESC
            LIMIT 5
        ";
        if ($res = $this->conn->query($sqlApplications)) {
            while ($row = $res->fetch_assoc()) {
                $recentApplications[] = $row;
            }
            $res->free();
        }

        // Recent customers
        $recentCustomers = [];
        $sqlCustomers = "
            SELECT id, name, email, phone, company_name, created_at
            FROM phpcrm_customers
            ORDER BY id DESC
            LIMIT 5
        ";
        if ($res = $this->conn->query($sqlCustomers)) {
            while ($row = $res->fetch_assoc()) {
                $recentCustomers[] = $row;
            }
            $res->free();
        }

        // Include view
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
