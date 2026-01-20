<?php
/* 
=======================================================================
 PHPCRM — Open Source CRM Software
 Version: 8.1
 License: MIT Open Source License
 Developed & Maintained By: PHPCRM (https://www.phpcrm.com)
=======================================================================
*/

// app/controllers/StaffController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Staff.php';

class StaffController extends Controller
{
    protected $staff;

    public function __construct($conn)
    {
        parent::__construct($conn);
        $this->staff = new Staff($conn);

        // Simple auth check
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index()
    {
        $staffList = $this->staff->all();
        
        $successMsg = $_SESSION['staff_success'] ?? '';
        $errorMsg = $_SESSION['staff_error'] ?? '';
        unset($_SESSION['staff_success'], $_SESSION['staff_error']);

        parent::view('staff/index', [
            'staffList' => $staffList,
            'successMsg' => $successMsg,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function create()
    {
        $errorMsg = $_SESSION['add_staff_error'] ?? '';
        $successMsg = $_SESSION['add_staff_success'] ?? '';
        $old = $_SESSION['add_staff_old'] ?? [];
        unset($_SESSION['add_staff_error'], $_SESSION['add_staff_success'], $_SESSION['add_staff_old']);

        parent::view('staff/create', [
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
            'old' => $old,
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('staff.php?a=create');
        }

        $name = trim($_POST['name'] ?? '');
        $role = trim($_POST['role'] ?? '');

        // Validation
        if (empty($name)) {
            $_SESSION['add_staff_error'] = 'Staff name is required.';
            $_SESSION['add_staff_old'] = $_POST;
            $this->redirect('staff.php?a=create');
        }

        $data = [
            'name' => $name,
            'role' => $role,
        ];

        if ($this->staff->create($data)) {
            $_SESSION['staff_success'] = 'Staff member added successfully.';
            $this->redirect('staff.php');
        } else {
            $_SESSION['add_staff_error'] = 'Failed to add staff member. Please try again.';
            $_SESSION['add_staff_old'] = $_POST;
            $this->redirect('staff.php?a=create');
        }
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['staff_error'] = 'Invalid staff ID.';
            $this->redirect('staff.php');
        }

        $staffMember = $this->staff->find($id);
        if (!$staffMember) {
            $_SESSION['staff_error'] = 'Staff member not found.';
            $this->redirect('staff.php');
        }

        $errorMsg = $_SESSION['edit_staff_error'] ?? '';
        $successMsg = $_SESSION['edit_staff_success'] ?? '';
        unset($_SESSION['edit_staff_error'], $_SESSION['edit_staff_success']);

        parent::view('staff/edit', [
            'staff' => $staffMember,
            'errorMsg' => $errorMsg,
            'successMsg' => $successMsg,
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('staff.php');
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['staff_error'] = 'Invalid staff ID.';
            $this->redirect('staff.php');
        }

        $name = trim($_POST['name'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $status = (int)($_POST['status'] ?? 1);

        // Validation
        if (empty($name)) {
            $_SESSION['edit_staff_error'] = 'Staff name is required.';
            $this->redirect('staff.php?a=edit&id=' . $id);
        }

        $data = [
            'name' => $name,
            'role' => $role,
            'status' => $status,
        ];

        if ($this->staff->update($id, $data)) {
            $_SESSION['staff_success'] = 'Staff member updated successfully.';
            $this->redirect('staff.php');
        } else {
            $_SESSION['edit_staff_error'] = 'Failed to update staff member. Please try again.';
            $this->redirect('staff.php?a=edit&id=' . $id);
        }
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['staff_error'] = 'Invalid staff ID.';
            $this->redirect('staff.php');
        }

        if ($this->staff->delete($id)) {
            $_SESSION['staff_success'] = 'Staff member deleted successfully.';
        } else {
            $_SESSION['staff_error'] = 'Failed to delete staff member. Please try again.';
        }

        $this->redirect('staff.php');
    }
}
