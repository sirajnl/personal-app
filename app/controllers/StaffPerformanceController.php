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

// app/controllers/StaffPerformanceController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/StaffPerformance.php';

class StaffPerformanceController extends Controller
{
    protected $staffPerformance;

    public function __construct($conn)
    {
        parent::__construct($conn);
        $this->staffPerformance = new StaffPerformance($conn);

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index()
    {
        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));

        $allPerformance = $this->staffPerformance->getAllStaffPerformance($month, $year);
        $topPerformers = $this->staffPerformance->getTopPerformers($month, $year, 5);

        $successMsg = $_SESSION['staff_performance_success'] ?? '';
        $errorMsg = $_SESSION['staff_performance_error'] ?? '';
        unset($_SESSION['staff_performance_success'], $_SESSION['staff_performance_error']);

        parent::view('staff_performance/index', [
            'month' => $month,
            'year' => $year,
            'allPerformance' => $allPerformance,
            'topPerformers' => $topPerformers,
            'successMsg' => $successMsg,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function refresh()
    {
        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));

        // Get all staff members
        $staffList = $this->staffPerformance->getAllStaff();

        $updated = 0;
        foreach ($staffList as $staff) {
            if ($this->staffPerformance->updatePerformance($staff['id'], $month, $year)) {
                $updated++;
            }
        }

        $_SESSION['staff_performance_success'] = "Performance data refreshed successfully for {$updated} staff members.";
        $this->redirect("staff_performance.php?month={$month}&year={$year}");
    }
}
