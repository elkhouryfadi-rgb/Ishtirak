-- =====================================================================
-- Ishtirak - Generator Billing & Meter Reading
-- Schema derived from TDD v1.0 (Draft), section 4
-- Target: MySQL 8.0+ (also runs on MariaDB 10.4+ / XAMPP)
-- Engine: InnoDB (transactions, foreign keys, row locks)
-- Money: DECIMAL(12,2) | meter values: DECIMAL(10,1) | kWh price: DECIMAL(12,4)
-- NOTE: the official source of truth in the project is Laravel migrations.
--       Use this file to review, import into phpMyAdmin, or draw the ERD.
--       Do NOT import it and then run `php artisan migrate` on the same DB.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `ishtirak`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ishtirak`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `audit_logs`, `payments`, `bills`, `readings`, `tariff_rates`,
  `billing_periods`, `subscribers`, `reading_routes`,
  `model_has_roles`, `model_has_permissions`, `role_has_permissions`,
  `roles`, `permissions`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 4.1 users  (BR-01, BR-03) - roles live in spatie tables below
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(100) NOT NULL,
  `email`             VARCHAR(150) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password`          VARCHAR(255) NOT NULL COMMENT 'bcrypt hash, never plain text',
  `is_active`         TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'false blocks login',
  `remember_token`    VARCHAR(100) NULL DEFAULT NULL,
  `created_at`        TIMESTAMP NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- spatie/laravel-permission tables (roles: owner, office_staff, reader, collector)
-- ---------------------------------------------------------------------
CREATE TABLE `permissions` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `model_type`    VARCHAR(255) NOT NULL,
  `model_id`      BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `model_id`, `model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `fk_mhp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id`    BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id`   BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `model_id`, `model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `fk_mhr_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id`       BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `fk_rhp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rhp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.2 reading_routes  (R1, BR-03)
-- ---------------------------------------------------------------------
CREATE TABLE `reading_routes` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(80) NOT NULL COMMENT 'e.g. Route A - Abou Samra',
  `reader_id`  BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'assigned reader; null until assigned',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reading_routes_name_unique` (`name`),
  KEY `reading_routes_reader_id_index` (`reader_id`),
  CONSTRAINT `fk_routes_reader` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.3 subscribers  (R1, BR-07, BR-08)
-- metered => meter_number + initial_reading required; fixed => both NULL
-- ---------------------------------------------------------------------
CREATE TABLE `subscribers` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id`        BIGINT UNSIGNED NOT NULL,
  `full_name`       VARCHAR(120) NOT NULL,
  `building`        VARCHAR(120) NOT NULL,
  `unit`            VARCHAR(30) NULL DEFAULT NULL,
  `phone`           VARCHAR(20) NULL DEFAULT NULL COMMENT 'BR-07: never sent to readers',
  `billing_type`    ENUM('metered','fixed') NOT NULL,
  `amperage`        SMALLINT UNSIGNED NOT NULL,
  `meter_number`    VARCHAR(30) NULL DEFAULT NULL,
  `initial_reading` DECIMAL(10,1) NULL DEFAULT NULL,
  `deleted_at`      TIMESTAMP NULL DEFAULT NULL COMMENT 'soft delete when subscription ends',
  `created_at`      TIMESTAMP NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_meter_number_unique` (`meter_number`),
  KEY `subscribers_route_billing_idx` (`route_id`, `billing_type`),
  CONSTRAINT `fk_subscribers_route` FOREIGN KEY (`route_id`) REFERENCES `reading_routes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_subscribers_amperage` CHECK (`amperage` > 0),
  CONSTRAINT `chk_subscribers_initial` CHECK (`initial_reading` IS NULL OR `initial_reading` >= 0),
  CONSTRAINT `chk_subscribers_type` CHECK (
    (`billing_type` = 'metered' AND `meter_number` IS NOT NULL AND `initial_reading` IS NOT NULL)
    OR (`billing_type` = 'fixed' AND `meter_number` IS NULL AND `initial_reading` IS NULL)
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.4 billing_periods  (R3, BR-04) - billed periods are read-only
-- "at most one open period" is enforced in BillingService
-- ---------------------------------------------------------------------
CREATE TABLE `billing_periods` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `period`     CHAR(7) NOT NULL COMMENT 'YYYY-MM e.g. 2026-12',
  `kwh_price`  DECIMAL(12,4) NOT NULL,
  `currency`   CHAR(3) NOT NULL DEFAULT 'USD' COMMENT 'USD or LBP (open question)',
  `status`     ENUM('open','billed') NOT NULL DEFAULT 'open',
  `billed_at`  TIMESTAMP NULL DEFAULT NULL,
  `billed_by`  BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `billing_periods_period_unique` (`period`),
  CONSTRAINT `fk_periods_billed_by` FOREIGN KEY (`billed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_periods_price` CHECK (`kwh_price` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.5 tariff_rates  (R3) - fees per amperage for a period
-- ---------------------------------------------------------------------
CREATE TABLE `tariff_rates` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `billing_period_id` BIGINT UNSIGNED NOT NULL,
  `amperage`          SMALLINT UNSIGNED NOT NULL,
  `metered_fixed_fee` DECIMAL(12,2) NOT NULL COMMENT 'monthly fee added to metered bills',
  `fixed_flat_amount` DECIMAL(12,2) NOT NULL COMMENT 'whole bill for fixed-amperage subscribers',
  `created_at`        TIMESTAMP NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tariff_rates_period_amperage_unique` (`billing_period_id`, `amperage`),
  CONSTRAINT `fk_tariff_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_tariff_fee` CHECK (`metered_fixed_fee` >= 0),
  CONSTRAINT `chk_tariff_flat` CHECK (`fixed_flat_amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.6 readings  (R2, BR-02, BR-04, BR-05)
-- unique client_uuid = offline idempotency; unique (subscriber, period) = BR-02
-- ---------------------------------------------------------------------
CREATE TABLE `readings` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid`       CHAR(36) NOT NULL COMMENT 'generated on the phone',
  `subscriber_id`     BIGINT UNSIGNED NOT NULL,
  `billing_period_id` BIGINT UNSIGNED NOT NULL,
  `reader_id`         BIGINT UNSIGNED NOT NULL,
  `previous_value`    DECIMAL(10,1) NOT NULL COMMENT 'snapshot: last value or initial_reading',
  `current_value`     DECIMAL(10,1) NOT NULL,
  `consumption_kwh`   DECIMAL(10,1) NOT NULL COMMENT 'max(current - previous, 0)',
  `is_flagged`        TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'lower than previous or unusually high',
  `note`              VARCHAR(255) NULL DEFAULT NULL COMMENT 'required when current < previous',
  `recorded_at`       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'time on the phone',
  `created_at`        TIMESTAMP NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `readings_client_uuid_unique` (`client_uuid`),
  UNIQUE KEY `readings_subscriber_period_unique` (`subscriber_id`, `billing_period_id`),
  KEY `readings_period_reader_idx` (`billing_period_id`, `reader_id`),
  KEY `readings_reader_id_foreign` (`reader_id`),
  CONSTRAINT `fk_readings_subscriber` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_readings_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_readings_reader` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_readings_prev` CHECK (`previous_value` >= 0),
  CONSTRAINT `chk_readings_curr` CHECK (`current_value` >= 0 AND `current_value` <= 9999999.9),
  CONSTRAINT `chk_readings_cons` CHECK (`consumption_kwh` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.7 bills  (R3, R4) - one bill per subscriber per period
-- metered = round(consumption * kwh_price, 2) + metered_fixed_fee + carried
-- fixed   = fixed_flat_amount + carried
-- ---------------------------------------------------------------------
CREATE TABLE `bills` (
  `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscriber_id`       BIGINT UNSIGNED NOT NULL,
  `billing_period_id`   BIGINT UNSIGNED NOT NULL,
  `reading_id`          BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'null for fixed-amperage bills',
  `billing_type`        ENUM('metered','fixed') NOT NULL COMMENT 'snapshot at billing time',
  `amperage`            SMALLINT UNSIGNED NOT NULL COMMENT 'snapshot at billing time',
  `consumption_kwh`     DECIMAL(10,1) NULL DEFAULT NULL COMMENT 'snapshot (metered only)',
  `kwh_price`           DECIMAL(12,4) NULL DEFAULT NULL COMMENT 'snapshot (metered only)',
  `energy_charge`       DECIMAL(12,2) NOT NULL COMMENT 'consumption x price, 0 if fixed',
  `fixed_charge`        DECIMAL(12,2) NOT NULL COMMENT 'fixed fee or flat amount',
  `carried_balance`     DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'unpaid from previous bill',
  `total_due`           DECIMAL(12,2) NOT NULL,
  `amount_paid`         DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'sum of payments',
  `status`              ENUM('unpaid','partially_paid','paid','carried_over') NOT NULL DEFAULT 'unpaid',
  `carried_into_bill_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'next bill that took over the remainder',
  `created_at`          TIMESTAMP NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bills_subscriber_period_unique` (`subscriber_id`, `billing_period_id`),
  UNIQUE KEY `bills_reading_id_unique` (`reading_id`),
  KEY `bills_period_status_idx` (`billing_period_id`, `status`),
  KEY `bills_carried_into_idx` (`carried_into_bill_id`),
  CONSTRAINT `fk_bills_subscriber` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_bills_period` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_bills_reading` FOREIGN KEY (`reading_id`) REFERENCES `readings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_bills_carried_into` FOREIGN KEY (`carried_into_bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_bills_energy` CHECK (`energy_charge` >= 0),
  CONSTRAINT `chk_bills_fixed` CHECK (`fixed_charge` >= 0),
  CONSTRAINT `chk_bills_total` CHECK (`total_due` = `energy_charge` + `fixed_charge` + `carried_balance`),
  CONSTRAINT `chk_bills_paid` CHECK (`amount_paid` >= 0 AND `amount_paid` <= `total_due`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.8 payments  (R4, BR-06) - immutable once recorded
-- ---------------------------------------------------------------------
CREATE TABLE `payments` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid`  CHAR(36) NOT NULL COMMENT 'generated when the payment form opens; stops double-clicks',
  `bill_id`      BIGINT UNSIGNED NOT NULL,
  `collector_id` BIGINT UNSIGNED NOT NULL,
  `amount`       DECIMAL(12,2) NOT NULL,
  `paid_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note`         VARCHAR(255) NULL DEFAULT NULL,
  `created_at`   TIMESTAMP NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_client_uuid_unique` (`client_uuid`),
  KEY `payments_bill_id_index` (`bill_id`),
  KEY `payments_collector_id_foreign` (`collector_id`),
  CONSTRAINT `fk_payments_bill` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_payments_collector` FOREIGN KEY (`collector_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_payments_amount` CHECK (`amount` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4.9 audit_logs - append-only history of sensitive changes
-- ---------------------------------------------------------------------
CREATE TABLE `audit_logs` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`        BIGINT UNSIGNED NOT NULL,
  `action`         VARCHAR(50) NOT NULL COMMENT 'e.g. reading.corrected, bills.generated',
  `auditable_type` VARCHAR(100) NOT NULL,
  `auditable_id`   BIGINT UNSIGNED NOT NULL,
  `old_values`     JSON NULL DEFAULT NULL COMMENT 'never include passwords',
  `new_values`     JSON NULL DEFAULT NULL,
  `reason`         VARCHAR(255) NULL DEFAULT NULL COMMENT 'required for corrections after billing',
  `created_at`     TIMESTAMP NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_idx` (`auditable_type`, `auditable_id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Base roles (TDD section 6.1). Users/demo data come from the seeders.
-- ---------------------------------------------------------------------
INSERT INTO `roles` (`name`, `guard_name`, `created_at`, `updated_at`) VALUES
  ('owner',        'web', NOW(), NOW()),
  ('office_staff', 'web', NOW(), NOW()),
  ('reader',       'web', NOW(), NOW()),
  ('collector',    'web', NOW(), NOW());
