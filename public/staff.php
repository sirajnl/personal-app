<?php
/* 
=======================================================================
 PHPCRM — Open Source CRM Software
 Version: 8.1
 License: MIT Open Source License
 Developed & Maintained By: PHPCRM (https://www.phpcrm.com)
=======================================================================
*/

session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/controllers/StaffController.php';

$action = $_GET['a'] ?? 'index';

$controller = new StaffController($conn);

// Check if method exists
if (!method_exists($controller, $action)) {
    $action = 'index';
}

$controller->$action();
