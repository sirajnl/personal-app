-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 01, 2025 at 08:55 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `access_credit_coop`
--

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_customers`
--

CREATE TABLE `phpcrm_customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_code` varchar(50) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `company_reg_no` varchar(100) DEFAULT NULL,
  `company_address` text DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `employees` varchar(20) DEFAULT NULL,
  `user_status` enum('hot','warm','busy','cool','appointment','closed') NOT NULL DEFAULT 'warm',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phpcrm_customers`
--

INSERT INTO `phpcrm_customers` (`id`, `customer_code`, `name`, `email`, `phone`, `company_name`, `company_reg_no`, `company_address`, `country`, `role`, `employees`, `user_status`, `created_at`, `updated_at`) VALUES
(3, 'CUST-0182', 'Test Customer', 'test@gmail.com', '(888) 888-8888', 'Test', 'Kobu', 'c-81, kv2 Sector 82 Noida', 'India', 'Sr Manager', '1-10', 'active', '2025-11-29 14:31:44', '2025-12-01 07:32:28');

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_leads`
--

CREATE TABLE `phpcrm_leads` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `lead_source` varchar(100) DEFAULT NULL,
  `status` enum('new','contacted','qualified','lost') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phpcrm_leads`
--

INSERT INTO `phpcrm_leads` (`id`, `name`, `email`, `phone`, `company_name`, `lead_source`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Test Lead', 'test@gmail.com', '(888) 888-8888', 'Kobu', 'dd', 'contacted', '2025-11-29 15:25:13', '2025-12-01 07:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_notes`
--

CREATE TABLE `phpcrm_notes` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `note` text NOT NULL,
  `added_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_tasks`
--

CREATE TABLE `phpcrm_tasks` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `followup_date` datetime NOT NULL,
  `status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_products`
--

CREATE TABLE `phpcrm_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_type` enum('gold_deposit','fixed_deposit','gold_loan','karshika_vaipa','fixed_gold_loan','business_loan','mini_investment') NOT NULL,
  `rate_per_gram` decimal(10,2) DEFAULT NULL,
  `interest_rate` decimal(5,2) NOT NULL,
  `profit_percentage` decimal(5,2) DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `processing_fee_percentage` decimal(5,2) DEFAULT NULL,
  `loan_percentage` decimal(5,2) DEFAULT NULL,
  `minimum_amount` decimal(15,2) DEFAULT NULL,
  `maximum_amount` decimal(15,2) DEFAULT NULL,
  `emi_amount` decimal(10,2) DEFAULT NULL,
  `fine_per_day` decimal(10,2) DEFAULT NULL,
  `documents_required` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phpcrm_products`
--

INSERT INTO `phpcrm_products` (`id`, `product_name`, `product_type`, `rate_per_gram`, `interest_rate`, `profit_percentage`, `duration_months`, `duration_days`, `processing_fee_percentage`, `loan_percentage`, `minimum_amount`, `maximum_amount`, `emi_amount`, `fine_per_day`, `documents_required`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Gold Deposit 4500', 'gold_deposit', 4500.00, 0.00, 7.00, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Gold deposit per gram 4500 - 7% profit per year', 'active', NOW(), NOW()),
(2, 'Gold Deposit 5000', 'gold_deposit', 5000.00, 0.00, 6.00, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Gold deposit per gram 5000 - 6% profit per year', 'active', NOW(), NOW()),
(3, 'Fixed Deposit', 'fixed_deposit', NULL, 0.00, 18.50, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Fixed deposit profit 12 to 25% per year (average 18.5%)', 'active', NOW(), NOW()),
(4, 'Gold Loan Standard', 'gold_loan', 4100.00, 8.50, NULL, 6, NULL, 0.50, 75.00, NULL, NULL, NULL, NULL, NULL, 'Gold loan amount 75% of daily market value, interest 8.5% for 6 months, zero% gold loan gram rate 4100 fixed', 'active', NOW(), NOW()),
(5, 'Karshika Vaipa Gold Loan', 'karshika_vaipa', 5000.00, 4.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '5 cent land tax, any other ID', 'Karshika vaipa gold loan gram rate 5000 fixed, interest 4% per year, any time withdrawal', 'active', NOW(), NOW()),
(6, 'Fixed Gold Loan', 'fixed_gold_loan', 6300.00, 12.00, NULL, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Customer ID proof', 'Fixed gold loan 6300/gram, interest 12% per year, any time withdrawal', 'active', NOW(), NOW()),
(7, 'Business Loan', 'business_loan', NULL, 3.50, NULL, NULL, 120, NULL, NULL, 60000.00, 60000.00, 520.00, 150.00, 'Customer ID proof, 2 blank checks, 200 stamp paper, shop licence/municipality licence', 'Business loan amount 60000 locking in customer account 10000 rs, duration 120 days, EMI 520rs/119 days, 220rs/1day fine 150 per day, interest amount 2100, interest 3.5%', 'active', NOW(), NOW()),
(8, 'Mini Investment 500', 'mini_investment', NULL, 0.00, 110.00, 20, NULL, NULL, NULL, 500.00, 500.00, NULL, NULL, NULL, 'Mini investment 500 * 20 months return cash 10500', 'active', NOW(), NOW()),
(9, 'Mini Investment 1000', 'mini_investment', NULL, 0.00, 110.00, 20, NULL, NULL, NULL, 1000.00, 1000.00, NULL, NULL, NULL, 'Mini investment 1000 * 20 months return cash 21000', 'active', NOW(), NOW()),
(10, 'Mini Investment 1500', 'mini_investment', NULL, 0.00, 110.00, 20, NULL, NULL, NULL, 1500.00, 1500.00, NULL, NULL, NULL, 'Mini investment 1500 * 20 months return cash 31500', 'active', NOW(), NOW()),
(11, 'Mini Investment 2500', 'mini_investment', NULL, 0.00, 110.00, 20, NULL, NULL, NULL, 2500.00, 2500.00, NULL, NULL, NULL, 'Mini investment 2500 * 20 months return cash 52500', 'active', NOW(), NOW()),
(12, 'Mini Investment 5000', 'mini_investment', NULL, 0.00, 111.00, 20, NULL, NULL, NULL, 5000.00, 5000.00, NULL, NULL, NULL, 'Mini investment 5000 * 20 months return cash 105500', 'active', NOW(), NOW()),
(13, 'Mini Investment 10000', 'mini_investment', NULL, 0.00, 111.00, 20, NULL, NULL, NULL, 10000.00, 10000.00, NULL, NULL, NULL, 'Mini investment 10000 * 20 months return cash 211000', 'active', NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_customer_products`
--

CREATE TABLE `phpcrm_customer_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `staff_id` int(10) UNSIGNED NOT NULL,
  `application_number` varchar(50) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `gold_weight_grams` decimal(10,3) DEFAULT NULL,
  `interest_amount` decimal(15,2) DEFAULT NULL,
  `processing_fee` decimal(10,2) DEFAULT NULL,
  `emi_amount` decimal(10,2) DEFAULT NULL,
  `total_return_amount` decimal(15,2) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','completed','closed','defaulted') NOT NULL DEFAULT 'active',
  `documents_submitted` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_staff_performance`
--

CREATE TABLE `phpcrm_staff_performance` (
  `id` int(10) UNSIGNED NOT NULL,
  `staff_id` int(10) UNSIGNED NOT NULL,
  `month` int(2) NOT NULL,
  `year` int(4) NOT NULL,
  `fd_count` int(11) DEFAULT 0,
  `fd_amount` decimal(15,2) DEFAULT 0.00,
  `gd_count` int(11) DEFAULT 0,
  `gd_amount` decimal(15,2) DEFAULT 0.00,
  `mini_invest_count` int(11) DEFAULT 0,
  `mini_invest_amount` decimal(15,2) DEFAULT 0.00,
  `gold_loan_count` int(11) DEFAULT 0,
  `gold_loan_amount` decimal(15,2) DEFAULT 0.00,
  `business_loan_count` int(11) DEFAULT 0,
  `business_loan_amount` decimal(15,2) DEFAULT 0.00,
  `total_applications` int(11) DEFAULT 0,
  `total_amount` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phpcrm_users`
--

CREATE TABLE `phpcrm_users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phpcrm_users`
--

INSERT INTO `phpcrm_users` (`id`, `username`, `email`, `password_hash`, `full_name`, `status`, `created_at`) VALUES
(1, 'admin@accesscreditcoop.com', 'admin@accesscreditcoop.com', '$2y$10$Hu4FiITudYgpDGVA8/u5yeFSzIG3xifeA38Lsk8RACYkxASL4.JcW', 'Administrator', 1, '2025-11-29 12:19:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `phpcrm_customers`
--
ALTER TABLE `phpcrm_customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `phpcrm_leads`
--
ALTER TABLE `phpcrm_leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phpcrm_notes`
--
ALTER TABLE `phpcrm_notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phpcrm_tasks`
--
ALTER TABLE `phpcrm_tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phpcrm_products`
--
ALTER TABLE `phpcrm_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phpcrm_customer_products`
--
ALTER TABLE `phpcrm_customer_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `application_number` (`application_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `phpcrm_staff_performance`
--
ALTER TABLE `phpcrm_staff_performance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_month_year` (`staff_id`, `month`, `year`);

--
-- Indexes for table `phpcrm_users`
--
ALTER TABLE `phpcrm_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `phpcrm_customers`
--
ALTER TABLE `phpcrm_customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `phpcrm_leads`
--
ALTER TABLE `phpcrm_leads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phpcrm_notes`
--
ALTER TABLE `phpcrm_notes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phpcrm_tasks`
--
ALTER TABLE `phpcrm_tasks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phpcrm_products`
--
ALTER TABLE `phpcrm_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `phpcrm_customer_products`
--
ALTER TABLE `phpcrm_customer_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpcrm_staff_performance`
--
ALTER TABLE `phpcrm_staff_performance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpcrm_users`
--
ALTER TABLE `phpcrm_users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
