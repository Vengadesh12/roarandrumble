-- =====================================================================
-- Office Attendance Management System - MySQL schema + seed data
-- ---------------------------------------------------------------------
-- Import this file in XAMPP (phpMyAdmin > Import, or via CLI):
--   mysql -u root attendance_db < database/sql/attendance_system.sql
--
-- Default logins (password for all: "password"):
--   Admin    : admin@attendance.test
--   Employee : employee@attendance.test / priya@attendance.test
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Table: users
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `mobile` VARCHAR(255) DEFAULT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'employee',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `profile_image` VARCHAR(255) DEFAULT NULL,
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: attendances
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `attendances` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `work_date` DATE NOT NULL,
    `check_in` DATETIME DEFAULT NULL,
    `check_out` DATETIME DEFAULT NULL,
    `worked_hours` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `attendances_user_id_work_date_unique` (`user_id`, `work_date`),
    CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: leave_requests
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leave_requests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `type` VARCHAR(255) NOT NULL DEFAULT 'casual',
    `reason` TEXT NOT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
    `reviewed_by` BIGINT UNSIGNED DEFAULT NULL,
    `admin_remarks` TEXT DEFAULT NULL,
    `reviewed_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `leave_requests_user_id_foreign` (`user_id`),
    KEY `leave_requests_reviewed_by_foreign` (`reviewed_by`),
    CONSTRAINT `leave_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `leave_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Seed data (password hash below corresponds to the plain text "password")
-- ---------------------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `email_verified_at`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@attendance.test', '9000000001', NOW(), '$2y$10$w7Xcu6awFVxN9bqBeYABV.0Q1R8cjRXHeI0vRdGIsvUBvnK5772US', 'admin', 'active', NOW(), NOW()),
(2, 'Ravi Kumar', 'employee@attendance.test', '9000000002', NOW(), '$2y$10$w7Xcu6awFVxN9bqBeYABV.0Q1R8cjRXHeI0vRdGIsvUBvnK5772US', 'employee', 'active', NOW(), NOW()),
(3, 'Priya Sharma', 'priya@attendance.test', '9000000003', NOW(), '$2y$10$w7Xcu6awFVxN9bqBeYABV.0Q1R8cjRXHeI0vRdGIsvUBvnK5772US', 'employee', 'active', NOW(), NOW());

INSERT INTO `leave_requests` (`user_id`, `start_date`, `end_date`, `type`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'casual', 'Family function.', 'pending', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
