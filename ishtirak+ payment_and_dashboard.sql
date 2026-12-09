-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 28, 2026 at 05:35 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ishtirak`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. reading.corrected, bills.generated',
  `auditable_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` bigint UNSIGNED NOT NULL,
  `old_values` json DEFAULT NULL COMMENT 'never include passwords',
  `new_values` json DEFAULT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'required for corrections after billing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_idx` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `billing_periods`
--

DROP TABLE IF EXISTS `billing_periods`;
CREATE TABLE IF NOT EXISTS `billing_periods` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `period` char(7) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'YYYY-MM e.g. 2026-12',
  `kwh_price` decimal(12,4) NOT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD' COMMENT 'USD or LBP (open question)',
  `status` enum('open','billed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `billed_at` timestamp NULL DEFAULT NULL,
  `billed_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `billing_periods_period_unique` (`period`),
  KEY `fk_periods_billed_by` (`billed_by`)
) ;

--
-- Dumping data for table `billing_periods`
--

INSERT INTO `billing_periods` (`id`, `period`, `kwh_price`, `currency`, `status`, `billed_at`, `billed_by`, `created_at`, `updated_at`) VALUES
(1, '2026-11', 0.4200, 'USD', 'billed', '2026-11-20 08:00:00', 1, '2026-11-26 17:30:33', '2026-11-26 17:30:33');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

DROP TABLE IF EXISTS `bills`;
CREATE TABLE IF NOT EXISTS `bills` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscriber_id` bigint UNSIGNED NOT NULL,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `reading_id` bigint UNSIGNED DEFAULT NULL COMMENT 'null for fixed-amperage bills',
  `billing_type` enum('metered','fixed') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'snapshot at billing time',
  `amperage` smallint UNSIGNED NOT NULL COMMENT 'snapshot at billing time',
  `consumption_kwh` decimal(10,1) DEFAULT NULL COMMENT 'snapshot (metered only)',
  `kwh_price` decimal(12,4) DEFAULT NULL COMMENT 'snapshot (metered only)',
  `energy_charge` decimal(12,2) NOT NULL COMMENT 'consumption x price, 0 if fixed',
  `fixed_charge` decimal(12,2) NOT NULL COMMENT 'fixed fee or flat amount',
  `carried_balance` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'unpaid from previous bill',
  `total_due` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'sum of payments',
  `status` enum('unpaid','partially_paid','paid','carried_over') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `carried_into_bill_id` bigint UNSIGNED DEFAULT NULL COMMENT 'next bill that took over the remainder',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `public_code` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `prev_reading` int UNSIGNED DEFAULT NULL,
  `curr_reading` int UNSIGNED DEFAULT NULL,
  `kwh` int UNSIGNED DEFAULT NULL,
  `rate` decimal(8,2) NOT NULL DEFAULT '0.00',
  `fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `amp_rate` decimal(8,2) NOT NULL DEFAULT '0.00',
  `base` decimal(10,2) NOT NULL DEFAULT '0.00',
  `arrears` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `bills_subscriber_period_unique` (`subscriber_id`,`billing_period_id`),
  UNIQUE KEY `bills_reading_id_unique` (`reading_id`),
  KEY `bills_period_status_idx` (`billing_period_id`,`status`),
  KEY `bills_carried_into_idx` (`carried_into_bill_id`)
) ;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `subscriber_id`, `billing_period_id`, `reading_id`, `billing_type`, `amperage`, `consumption_kwh`, `kwh_price`, `energy_charge`, `fixed_charge`, `carried_balance`, `total_due`, `amount_paid`, `status`, `carried_into_bill_id`, `created_at`, `updated_at`, `number`, `public_code`, `month`, `due_date`, `prev_reading`, `curr_reading`, `kwh`, `rate`, `fee`, `amp_rate`, `base`, `arrears`) VALUES
(1, 1, 1, 1, 'metered', 10, 207.0, 0.4200, 86.94, 8.00, 0.00, 94.94, 94.94, 'partially_paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-001', 'k3x9p2m7qa', 'Nov 2026', '2026-12-05', 4812, 5019, 207, 0.42, 8.00, 0.00, 94.94, 0.00),
(2, 2, 1, 2, 'metered', 5, 60.0, 0.4200, 25.20, 5.00, 62.00, 92.20, 92.20, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 15:58:40', 'B-2611-002', 'p8d2w5n1zr', 'Nov 2026', '2026-12-05', 2290, 2350, 60, 0.42, 5.00, 0.00, 30.20, 62.00),
(3, 3, 1, 3, 'metered', 20, 425.0, 0.4200, 178.50, 14.00, 0.00, 192.50, 192.50, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-003', 'm4t7c9q2xe', 'Nov 2026', '2026-12-05', 10230, 10655, 425, 0.42, 14.00, 0.00, 192.50, 0.00),
(4, 4, 1, NULL, 'fixed', 5, NULL, NULL, 0.00, 55.00, 110.00, 165.00, 165.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:08:38', 'B-2611-004', 'v1h6b3j8ky', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 55.00, 110.00),
(5, 5, 1, 4, 'metered', 10, 244.0, 0.4200, 102.48, 8.00, 0.00, 110.48, 110.48, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:24', 'B-2611-005', 'f9s2l7r4ud', 'Nov 2026', '2026-12-05', 7744, 7988, 244, 0.42, 8.00, 0.00, 110.48, 0.00),
(6, 6, 1, 5, 'metered', 15, 482.0, 0.4200, 202.44, 11.00, 0.00, 213.44, 213.44, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:29', 'B-2611-006', 'a5g8e1w6po', 'Nov 2026', '2026-12-05', 15420, 15902, 482, 0.42, 11.00, 0.00, 213.44, 0.00),
(7, 7, 1, NULL, 'fixed', 10, NULL, NULL, 0.00, 110.00, 0.00, 110.00, 110.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-007', 'q2n9y4c7tm', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 110.00, 0.00),
(8, 8, 1, 6, 'metered', 10, 171.0, 0.4200, 71.82, 8.00, 124.00, 203.82, 203.82, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:10:04', 'B-2611-008', 'z7k3m8v2hb', 'Nov 2026', '2026-12-05', 3360, 3531, 171, 0.42, 8.00, 0.00, 79.82, 124.00),
(9, 9, 1, 7, 'metered', 5, 133.0, 0.4200, 55.86, 5.00, 0.00, 60.86, 60.86, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:54', 'B-2611-009', 'c6r1t9w3jn', 'Nov 2026', '2026-12-05', 1920, 2053, 133, 0.42, 5.00, 0.00, 60.86, 0.00),
(10, 10, 1, 8, 'metered', 25, 700.0, 0.4200, 294.00, 17.00, 0.00, 311.00, 311.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:10:00', 'B-2611-010', 'h2u8s5d1xl', 'Nov 2026', '2026-12-05', 22840, 23540, 700, 0.42, 17.00, 0.00, 311.00, 0.00),
(11, 11, 1, 9, 'metered', 10, 150.0, 0.4200, 63.00, 8.00, 0.00, 71.00, 71.00, 'paid', NULL, '2026-11-26 18:25:52', '2026-11-26 16:27:07', 'B-2611-011', 'w4n8q1z6ty', 'Nov 2026', '2026-12-05', 5000, 5150, 150, 0.42, 8.00, 0.00, 71.00, 0.00),
(12, 12, 1, NULL, 'fixed', 10, NULL, NULL, 0.00, 110.00, 45.00, 155.00, 155.00, 'paid', NULL, '2026-11-26 18:34:02', '2026-11-26 16:36:45', 'B-2611-012', 'r5j2x9k4mv', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 110.00, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_11_26_170634_add_ishtirak_fields_to_bills_and_payments', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'generated when the payment form opens; stops double-clicks',
  `bill_id` bigint UNSIGNED NOT NULL,
  `collector_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `paid_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `receipt_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'office',
  `payer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collected_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_client_uuid_unique` (`client_uuid`),
  KEY `payments_bill_id_index` (`bill_id`),
  KEY `payments_collector_id_foreign` (`collector_id`)
) ;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `client_uuid`, `bill_id`, `collector_id`, `amount`, `paid_at`, `note`, `created_at`, `updated_at`, `receipt_no`, `method`, `reference`, `status`, `source`, `payer_phone`, `collected_by`, `confirmed_at`) VALUES
(18, 'f4f4abb2-e9c2-11f1-80df-bceca02c18c3', 1, 3, 94.94, '2026-11-21 12:00:00', 'Full cash payment', '2026-11-21 12:00:00', '2026-11-21 12:00:00', 'R-1101', 'cash', NULL, 'confirmed', 'field', '+96170112334', 'Tony', '2026-11-21 12:00:00'),
(19, 'f4f4b252-e9c2-11f1-80df-bceca02c18c3', 3, 3, 192.50, '2026-11-22 08:30:00', 'Full cash payment', '2026-11-22 08:30:00', '2026-11-22 08:30:00', 'R-1102', 'cash', NULL, 'confirmed', 'field', '+9613445091', 'Tony', '2026-11-22 08:30:00'),
(20, 'f4f4b3ec-e9c2-11f1-80df-bceca02c18c3', 5, 4, 50.00, '2026-11-23 07:15:00', 'Partial, via Whish', '2026-11-23 07:15:00', '2026-11-23 10:00:00', 'R-1103', 'whish', 'WH-558201', 'confirmed', 'subscriber', '+96170556902', 'Nadine', '2026-11-23 10:00:00'),
(21, 'f4f4b502-e9c2-11f1-80df-bceca02c18c3', 7, 4, 110.00, '2026-11-24 14:40:00', 'Full, via OMT', '2026-11-24 14:40:00', '2026-11-24 16:00:00', 'R-1104', 'omt', 'OMT-77412', 'confirmed', 'subscriber', '+96181220640', 'Nadine', '2026-11-24 16:00:00'),
(22, '1f1c832d-adbf-45ff-9879-cece14237689', 2, 3, 92.20, '2026-11-26 15:58:40', NULL, '2026-11-26 15:58:40', '2026-11-26 15:58:40', 'R-1122', 'whish', 'WH-558201', 'confirmed', 'office', NULL, 'Tony', '2026-11-26 15:58:40'),
(23, 'ade14fdf-967c-4157-a99c-6b4dc03c727f', 8, 4, 100.00, '2026-11-26 09:05:00', NULL, '2026-11-26 16:05:09', '2026-11-26 16:05:09', 'R-1123', 'whish', 'WH-601937', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:05:09'),
(24, '8c3e9ef8-07f9-4bf8-97d4-b5b80ed938e0', 4, 4, 165.00, '2026-11-26 16:06:20', NULL, '2026-11-26 16:08:38', '2026-11-26 16:08:38', 'R-1124', 'whish', '4821 7730', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:08:38'),
(25, '0bf9384a-4307-4c68-a5bc-414a7a059c3e', 5, 4, 60.48, '2026-11-26 16:09:13', NULL, '2026-11-26 16:09:24', '2026-11-26 16:09:24', 'R-1125', 'whish', '4586-4586', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:09:24'),
(26, 'e2e7842f-51b0-4ebb-9723-e1ed01348b7f', 6, 3, 213.44, '2026-11-26 16:09:29', NULL, '2026-11-26 16:09:29', '2026-11-26 16:09:29', 'R-1126', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:09:29'),
(27, 'c295c9ef-5c0c-4788-b0fb-17a9ecb6cc4f', 9, 3, 60.86, '2026-11-26 16:09:54', NULL, '2026-11-26 16:09:54', '2026-11-26 16:09:54', 'R-1127', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:09:54'),
(28, '11b2d8c9-a471-4cef-b684-02d563c3d2cf', 10, 3, 311.00, '2026-11-26 16:10:00', NULL, '2026-11-26 16:10:00', '2026-11-26 16:10:00', 'R-1128', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:10:00'),
(29, 'ed80cccd-066e-4036-a1d7-aaa47d7cb4de', 8, 3, 103.82, '2026-11-26 16:10:04', NULL, '2026-11-26 16:10:04', '2026-11-26 16:10:04', 'R-1129', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:10:04'),
(30, '8982255e-3a58-4e5c-a344-8a84a76e1c8e', 11, 4, 71.00, '2026-11-26 16:26:43', NULL, '2026-11-26 16:27:07', '2026-11-26 16:27:07', 'R-1130', 'whish', '4589-1235', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:27:07'),
(31, '1869837a-6449-458b-8b98-e981ce0a2520', 12, 4, 155.00, '2026-11-26 16:36:34', NULL, '2026-11-26 16:36:45', '2026-11-26 16:36:45', 'R-1131', 'omt', '4578-53834', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `payment_settings`
--

DROP TABLE IF EXISTS `payment_settings`;
CREATE TABLE IF NOT EXISTS `payment_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `whish_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whish_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `omt_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accept_cash` tinyint(1) NOT NULL DEFAULT '1',
  `accept_whish` tinyint(1) NOT NULL DEFAULT '1',
  `accept_omt` tinyint(1) NOT NULL DEFAULT '0',
  `due_days` tinyint UNSIGNED NOT NULL DEFAULT '15',
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `whish_number`, `whish_name`, `omt_number`, `accept_cash`, `accept_whish`, `accept_omt`, `due_days`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '70000111', 'Elie Bou Khalil', '70000111', 1, 1, 1, 15, 1, '2026-11-26 17:58:16', '2026-11-26 17:58:16');

-- --------------------------------------------------------

--
-- Table structure for table `payment_submissions`
--

DROP TABLE IF EXISTS `payment_submissions`;
CREATE TABLE IF NOT EXISTS `payment_submissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `bill_id` bigint UNSIGNED NOT NULL,
  `method` enum('whish','omt') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `screenshot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reject_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_method_transaction` (`method`,`transaction_id`),
  KEY `bill_id` (`bill_id`),
  KEY `reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_submissions`
--

INSERT INTO `payment_submissions` (`id`, `bill_id`, `method`, `transaction_id`, `amount`, `screenshot`, `payment_status`, `reject_reason`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 5, 'whish', 'WH-558201', 50.00, NULL, 'approved', NULL, 4, '2026-11-23 10:00:00', '2026-11-23 07:15:00', '2026-11-23 10:00:00'),
(2, 7, 'omt', 'OMT-77412', 110.00, NULL, 'approved', NULL, 4, '2026-11-24 16:00:00', '2026-11-24 14:40:00', '2026-11-24 16:00:00'),
(3, 8, 'whish', 'WH-601937', 100.00, NULL, 'approved', NULL, 4, '2026-11-26 16:05:09', '2026-11-26 09:05:00', '2026-11-26 16:05:09'),
(4, 9, 'whish', 'WH-000123', 60.86, NULL, 'rejected', 'Transfer not found in Whish account', 4, '2026-11-25 13:30:00', '2026-11-25 11:10:00', '2026-11-25 13:30:00'),
(5, 4, 'whish', '4821 7730', 165.00, NULL, 'approved', NULL, 4, '2026-11-26 16:08:38', '2026-11-26 16:06:20', '2026-11-26 16:08:38'),
(6, 5, 'whish', '4586-4586', 60.48, NULL, 'approved', NULL, 4, '2026-11-26 16:09:24', '2026-11-26 16:09:13', '2026-11-26 16:09:24'),
(7, 11, 'whish', '4589-1235', 71.00, NULL, 'approved', NULL, 4, '2026-11-26 16:27:07', '2026-11-26 16:26:43', '2026-11-26 16:27:07'),
(8, 12, 'omt', '4578-53834', 155.00, NULL, 'approved', NULL, 4, '2026-11-26 16:36:45', '2026-11-26 16:36:34', '2026-11-26 16:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `readings`
--

DROP TABLE IF EXISTS `readings`;
CREATE TABLE IF NOT EXISTS `readings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'generated on the phone',
  `subscriber_id` bigint UNSIGNED NOT NULL,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `reader_id` bigint UNSIGNED NOT NULL,
  `previous_value` decimal(10,1) NOT NULL COMMENT 'snapshot: last value or initial_reading',
  `current_value` decimal(10,1) NOT NULL,
  `consumption_kwh` decimal(10,1) NOT NULL COMMENT 'max(current - previous, 0)',
  `is_flagged` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'lower than previous or unusually high',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'required when current < previous',
  `recorded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'time on the phone',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `readings_client_uuid_unique` (`client_uuid`),
  UNIQUE KEY `readings_subscriber_period_unique` (`subscriber_id`,`billing_period_id`),
  KEY `readings_period_reader_idx` (`billing_period_id`,`reader_id`),
  KEY `readings_reader_id_foreign` (`reader_id`)
) ;

--
-- Dumping data for table `readings`
--

INSERT INTO `readings` (`id`, `client_uuid`, `subscriber_id`, `billing_period_id`, `reader_id`, `previous_value`, `current_value`, `consumption_kwh`, `is_flagged`, `note`, `recorded_at`, `created_at`, `updated_at`) VALUES
(1, 'f4e60dad-e9c2-11f1-80df-bceca02c18c3', 1, 1, 2, 4812.0, 5019.0, 207.0, 0, NULL, '2026-11-18 06:15:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(2, 'f4e6162c-e9c2-11f1-80df-bceca02c18c3', 2, 1, 2, 2290.0, 2350.0, 60.0, 0, NULL, '2026-11-18 06:22:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(3, 'f4e61837-e9c2-11f1-80df-bceca02c18c3', 3, 1, 2, 10230.0, 10655.0, 425.0, 0, NULL, '2026-11-18 06:31:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(4, 'f4e61958-e9c2-11f1-80df-bceca02c18c3', 5, 1, 2, 7744.0, 7988.0, 244.0, 0, NULL, '2026-11-18 07:05:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(5, 'f4e61a55-e9c2-11f1-80df-bceca02c18c3', 6, 1, 2, 15420.0, 15902.0, 482.0, 0, 'Checked photo, confirmed', '2026-11-18 07:12:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(6, 'f4e61b85-e9c2-11f1-80df-bceca02c18c3', 8, 1, 2, 3360.0, 3531.0, 171.0, 0, NULL, '2026-11-18 06:44:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(7, 'f4e61c77-e9c2-11f1-80df-bceca02c18c3', 9, 1, 2, 1920.0, 2053.0, 133.0, 0, NULL, '2026-11-18 06:50:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(8, 'f4e61d5a-e9c2-11f1-80df-bceca02c18c3', 10, 1, 2, 22840.0, 23540.0, 700.0, 0, NULL, '2026-11-18 07:20:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(9, 'd015f169-e9c6-11f1-80df-bceca02c18c3', 11, 1, 2, 5000.0, 5150.0, 150.0, 0, NULL, '2026-11-26 18:25:52', '2026-11-26 18:25:52', '2026-11-26 18:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `reading_routes`
--

DROP TABLE IF EXISTS `reading_routes`;
CREATE TABLE IF NOT EXISTS `reading_routes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. Route A - Abou Samra',
  `reader_id` bigint UNSIGNED DEFAULT NULL COMMENT 'assigned reader; null until assigned',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reading_routes_name_unique` (`name`),
  KEY `reading_routes_reader_id_index` (`reader_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reading_routes`
--

INSERT INTO `reading_routes` (`id`, `name`, `reader_id`, `created_at`, `updated_at`) VALUES
(1, 'Route A', NULL, '2026-11-26 17:19:18', '2026-11-26 17:19:18'),
(2, 'Route B', NULL, '2026-11-26 17:19:18', '2026-11-26 17:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'owner', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(2, 'office_staff', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(3, 'reader', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(4, 'collector', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `building` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'BR-07: never sent to readers',
  `billing_type` enum('metered','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amperage` smallint UNSIGNED NOT NULL,
  `meter_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `initial_reading` decimal(10,1) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'soft delete when subscription ends',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_meter_number_unique` (`meter_number`),
  KEY `subscribers_route_billing_idx` (`route_id`,`billing_type`)
) ;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `route_id`, `full_name`, `building`, `unit`, `phone`, `billing_type`, `amperage`, `meter_number`, `initial_reading`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rita Haddad', 'Bldg 3', '2A', '+96170112334', 'metered', 10, 'MTR-1001', 4812.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(2, 1, 'Fadi Khoury', 'Bldg 3', '4B', '+96171908221', 'metered', 5, 'MTR-1002', 2290.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(3, 1, 'Mini Market Nour', 'Bldg 5', 'Ground', '+9613445091', 'metered', 20, 'MTR-1003', 10230.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(4, 1, 'Georges Saab', 'Bldg 5', '1C', '+96176330118', 'fixed', 5, NULL, NULL, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(5, 2, 'Maya Aoun', 'Bldg 8', '3A', '+96170556902', 'metered', 10, 'MTR-1005', 7744.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(6, 2, 'Pharmacy Baabda', 'Bldg 8', 'Ground', '+9615921774', 'metered', 15, 'MTR-1006', 15420.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(7, 2, 'Elie Nassar', 'Bldg 11', '5B', '+96181220640', 'fixed', 10, NULL, NULL, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(8, 1, 'Lara Chidiac', 'Bldg 11', '2C', '+9613778415', 'metered', 10, 'MTR-1008', 3360.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(9, 1, 'Sami Karam', 'Bldg 3', '6A', '+96170640188', 'metered', 5, 'MTR-1009', 1920.0, NULL, '2026-11-26 17:50:32', '2026-11-26 17:50:32'),
(10, 2, 'Café Beit Jedde', 'Bldg 11', 'Ground', '+96171115873', 'metered', 25, 'MTR-1010', 22840.0, NULL, '2026-11-26 17:50:32', '2026-11-26 17:50:32'),
(11, 1, 'Joseph Aoun', 'Bldg 5', '3B', '+96170123456', 'metered', 10, 'MTR-1011', 5000.0, NULL, '2026-11-26 18:25:52', '2026-11-26 18:25:52'),
(12, 2, 'Nour Khalil', 'Bldg 8', '1A', '+96176445210', 'fixed', 10, NULL, NULL, NULL, '2026-11-26 18:34:02', '2026-11-26 18:34:02');

-- --------------------------------------------------------

--
-- Table structure for table `tariff_rates`
--

DROP TABLE IF EXISTS `tariff_rates`;
CREATE TABLE IF NOT EXISTS `tariff_rates` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `amperage` smallint UNSIGNED NOT NULL,
  `metered_fixed_fee` decimal(12,2) NOT NULL COMMENT 'monthly fee added to metered bills',
  `fixed_flat_amount` decimal(12,2) NOT NULL COMMENT 'whole bill for fixed-amperage subscribers',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tariff_rates_period_amperage_unique` (`billing_period_id`,`amperage`)
) ;

--
-- Dumping data for table `tariff_rates`
--

INSERT INTO `tariff_rates` (`id`, `billing_period_id`, `amperage`, `metered_fixed_fee`, `fixed_flat_amount`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 5.00, 55.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(2, 1, 10, 8.00, 110.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(3, 1, 15, 11.00, 165.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(4, 1, 20, 14.00, 220.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(5, 1, 25, 17.00, 275.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'bcrypt hash, never plain text',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'false blocks login',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Elie Bou Khalil', 'owner@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(2, 'Karim Mansour', 'reader@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(3, 'Tony Zgheib', 'collector@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(4, 'Nadine Saliba', 'office@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:41:50', '2026-11-26 17:41:50');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `billing_periods`
--
ALTER TABLE `billing_periods`
  ADD CONSTRAINT `fk_periods_billed_by` FOREIGN KEY (`billed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `fk_bills_carried_into` FOREIGN KEY (`carried_into_bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bills_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bills_reading` FOREIGN KEY (`reading_id`) REFERENCES `readings` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bills_subscriber` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `fk_mhp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `fk_mhr_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_bill` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_payments_collector` FOREIGN KEY (`collector_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD CONSTRAINT `payment_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment_submissions`
--
ALTER TABLE `payment_submissions`
  ADD CONSTRAINT `payment_submissions_ibfk_1` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `payment_submissions_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `readings`
--
ALTER TABLE `readings`
  ADD CONSTRAINT `fk_readings_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_readings_reader` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_readings_subscriber` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `reading_routes`
--
ALTER TABLE `reading_routes`
  ADD CONSTRAINT `fk_routes_reader` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `fk_rhp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rhp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD CONSTRAINT `fk_subscribers_route` FOREIGN KEY (`route_id`) REFERENCES `reading_routes` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `tariff_rates`
--
ALTER TABLE `tariff_rates`
  ADD CONSTRAINT `fk_tariff_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
