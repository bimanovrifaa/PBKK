-- ============================================================================
-- TIKETIN - Online Ticket Booking & Management System
-- MySQL 8 / MariaDB Schema DDL (13 Core Tables per PRD v1.0)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `tiketin_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tiketin_db`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `event_officers`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `payment_logs`;
DROP TABLE IF EXISTS `check_ins`;
DROP TABLE IF EXISTS `e_tickets`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `booking_items`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `ticket_categories`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `event_categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;

-- 1. roles
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. users
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `reset_token` VARCHAR(100) NULL,
  `reset_expires_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_id` (`role_id`),
  KEY `idx_users_status` (`status`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. event_categories
CREATE TABLE `event_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `icon` VARCHAR(60) NULL DEFAULT 'bi-calendar-event',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_event_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. events
CREATE TABLE `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organizer_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `event_name` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `description` TEXT NULL,
  `poster` VARCHAR(255) NULL,
  `event_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `venue` VARCHAR(180) NOT NULL,
  `address` TEXT NOT NULL,
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_events_slug` (`slug`),
  KEY `idx_events_organizer_id` (`organizer_id`),
  KEY `idx_events_category_id` (`category_id`),
  KEY `idx_events_status_date` (`status`, `event_date`),
  CONSTRAINT `fk_events_organizer` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_events_category` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. ticket_categories
CREATE TABLE `ticket_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` INT UNSIGNED NOT NULL,
  `ticket_name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `quota` INT UNSIGNED NOT NULL DEFAULT 0,
  `reserved_qty` INT UNSIGNED NOT NULL DEFAULT 0,
  `sold_qty` INT UNSIGNED NOT NULL DEFAULT 0,
  `max_per_order` INT UNSIGNED NOT NULL DEFAULT 5,
  `sale_start` DATETIME NULL,
  `sale_end` DATETIME NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ticket_categories_event_id` (`event_id`),
  KEY `idx_ticket_categories_status` (`status`),
  CONSTRAINT `fk_ticket_categories_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. bookings
CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` VARCHAR(40) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `booking_date` DATETIME NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_email` VARCHAR(150) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `admin_fee` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pending', 'paid', 'expired', 'cancelled', 'refunded') NOT NULL DEFAULT 'pending',
  `expired_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bookings_booking_code` (`booking_code`),
  KEY `idx_bookings_user_id` (`user_id`),
  KEY `idx_bookings_event_id` (`event_id`),
  KEY `idx_bookings_status` (`status`),
  KEY `idx_bookings_expired_at` (`expired_at`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_bookings_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. booking_items
CREATE TABLE `booking_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED NOT NULL,
  `ticket_category_id` INT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_booking_items_booking_id` (`booking_id`),
  KEY `idx_booking_items_ticket_category_id` (`ticket_category_id`),
  CONSTRAINT `fk_booking_items_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_booking_items_ticket_category` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. payments
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED NOT NULL,
  `payment_reference` VARCHAR(80) NOT NULL,
  `payment_method` ENUM('virtual_account', 'qris', 'e_wallet', 'bank_transfer', 'manual') NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_status` ENUM('pending', 'paid', 'failed', 'expired', 'refunded') NOT NULL DEFAULT 'pending',
  `payment_account` VARCHAR(120) NULL,
  `paid_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_reference` (`payment_reference`),
  KEY `idx_payments_booking_id` (`booking_id`),
  KEY `idx_payments_status` (`payment_status`),
  CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. e_tickets
CREATE TABLE `e_tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_item_id` INT UNSIGNED NOT NULL,
  `ticket_code` VARCHAR(50) NOT NULL,
  `attendee_name` VARCHAR(120) NOT NULL,
  `attendee_email` VARCHAR(150) NOT NULL,
  `qr_token` VARCHAR(128) NOT NULL,
  `status` ENUM('valid', 'used', 'cancelled') NOT NULL DEFAULT 'valid',
  `issued_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_e_tickets_ticket_code` (`ticket_code`),
  UNIQUE KEY `uq_e_tickets_qr_token` (`qr_token`),
  KEY `idx_e_tickets_booking_item_id` (`booking_item_id`),
  KEY `idx_e_tickets_status` (`status`),
  CONSTRAINT `fk_e_tickets_booking_item` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. check_ins
CREATE TABLE `check_ins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `e_ticket_id` INT UNSIGNED NOT NULL,
  `officer_id` INT UNSIGNED NOT NULL,
  `checkin_time` DATETIME NOT NULL,
  `status` ENUM('success', 'rejected_used', 'rejected_invalid', 'rejected_unpaid') NOT NULL DEFAULT 'success',
  `notes` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_check_ins_e_ticket_id` (`e_ticket_id`),
  KEY `idx_check_ins_officer_id` (`officer_id`),
  CONSTRAINT `fk_check_ins_e_ticket` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_check_ins_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. payment_logs
CREATE TABLE `payment_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_id` INT UNSIGNED NOT NULL,
  `gateway_event_id` VARCHAR(120) NULL,
  `payload` TEXT NOT NULL,
  `signature_valid` TINYINT(1) NOT NULL DEFAULT 0,
  `processed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payment_logs_gateway_event_id` (`gateway_event_id`),
  KEY `idx_payment_logs_payment_id` (`payment_id`),
  CONSTRAINT `fk_payment_logs_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. activity_logs
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL,
  `activity` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_user_id` (`user_id`),
  KEY `idx_activity_logs_created_at` (`created_at`),
  CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. event_officers
CREATE TABLE `event_officers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` INT UNSIGNED NOT NULL,
  `officer_id` INT UNSIGNED NOT NULL,
  `assigned_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_event_officers_pair` (`event_id`, `officer_id`),
  KEY `idx_event_officers_officer_id` (`officer_id`),
  CONSTRAINT `fk_event_officers_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_event_officers_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
