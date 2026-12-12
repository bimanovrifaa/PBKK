-- ============================================================================
-- ShopEase — Online Store (CodeIgniter 4 + MySQL)
-- Database Schema & Seed Data (db_shopease)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_shopease`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_shopease`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `shipments`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `addresses`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. users
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('customer', 'administrator', 'operator') NOT NULL DEFAULT 'customer',
  `phone` VARCHAR(30) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. categories
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. products
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(170) NOT NULL,
  `description` TEXT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `image` VARCHAR(255) NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_status_name` (`status`, `name`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. carts
CREATE TABLE `carts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_carts_user` (`user_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. cart_items
CREATE TABLE `cart_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_items_cart_product` (`cart_id`, `product_id`),
  KEY `idx_cart_items_product` (`product_id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. addresses
CREATE TABLE `addresses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `recipient_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `province` VARCHAR(80) NOT NULL,
  `postal_code` VARCHAR(12) NOT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_addresses_user` (`user_id`),
  CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. orders
CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `address_id` INT UNSIGNED NOT NULL,
  `order_number` VARCHAR(40) NOT NULL,
  `order_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `shipping_cost` DECIMAL(12,2) NOT NULL DEFAULT 15000.00,
  `total` DECIMAL(12,2) NOT NULL,
  `order_status` ENUM('pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled') NOT NULL DEFAULT 'pending_payment',
  `notes` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_number` (`order_number`),
  KEY `idx_orders_user_date` (`user_id`, `order_date`),
  KEY `idx_orders_status` (`order_status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_orders_address` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. order_items (snapshot nama & harga produk saat checkout)
CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. payments
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `method` VARCHAR(60) NOT NULL DEFAULT 'Transfer Bank Manual',
  `amount` DECIMAL(12,2) NOT NULL,
  `proof_file` VARCHAR(255) NULL,
  `payment_status` ENUM('unpaid', 'submitted', 'verified', 'rejected') NOT NULL DEFAULT 'unpaid',
  `verified_by` INT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_order` (`order_id`),
  KEY `idx_payments_status` (`payment_status`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. shipments
CREATE TABLE `shipments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `courier` VARCHAR(60) NULL,
  `tracking_number` VARCHAR(80) NULL,
  `shipment_status` ENUM('pending', 'packed', 'shipped', 'delivered') NOT NULL DEFAULT 'pending',
  `shipped_at` DATETIME NULL,
  `delivered_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_shipments_order` (`order_id`),
  CONSTRAINT `fk_shipments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA (Password semua akun demo: password123)
-- ============================================================================

INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `phone`, `is_active`) VALUES
('Admin ShopEase', 'admin@shopease.local', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 'administrator', '081100001111', 1),
('Raka Operator', 'operator@shopease.local', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 'operator', '081200002222', 1),
('Bima Novrifa Ananditya', 'bima@shopease.local', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 'customer', '081355551194', 1);

INSERT INTO `categories` (`name`, `slug`, `description`, `is_active`) VALUES
('Elektronik Meja', 'elektronik-meja', 'Aksesori kerja harian, keyboard mekanikal, mouse ergonomis, dan audio.', 1),
('Perlengkapan Belajar', 'perlengkapan-belajar', 'Tas laptop, buku catatan, dan perlengkapan produktivitas kampus.', 1),
('Gaya Hidup & Kopi', 'gaya-hidup-kopi', 'Tumbler insulasi, peralatan seduh manual, dan perlengkapan harian.', 1),
('Apparel Minimalis', 'apparel-minimalis', 'Kaos katun combed, jaket ringan, dan topi kanvas.', 1);

INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`) VALUES
(1, 'Keyboard Mekanikal K75 Tactile', 'keyboard-mekanikal-k75-tactile', 'Layout 75% ringkas dengan switch tactile senyap, keycap PBT double-shot, dan konektivitas USB-C.', 785000.00, 18, NULL, 'active'),
(1, 'Mouse Wireless Ergonomis M3', 'mouse-wireless-ergonomis-m3', 'Desain ergonomis untuk pemakaian jangka panjang dengan sensor 4000 DPI dan baterai isi ulang.', 349000.00, 26, NULL, 'active'),
(1, 'Desk Lamp LED Warm-Cool', 'desk-lamp-led-warm-cool', 'Lampu meja minimalis dengan 3 temperatur warna dan pengatur kecerahan sentuh.', 265000.00, 14, NULL, 'active'),
(2, 'Ransel Laptop Kanvas 15.6 Inch', 'ransel-laptop-kanvas-15-6', 'Kompartemen laptop berlapis busa, bahan kanvas tahan cipratan air, dan saku botol samping.', 425000.00, 20, NULL, 'active'),
(2, 'Notebook Grid Hardcover A5', 'notebook-grid-hardcover-a5', 'Kertas 100gsm tidak tembus tinta, 192 halaman dot-grid untuk catatan kuliah dan sketsa sistem.', 78000.00, 45, NULL, 'active'),
(3, 'Tumbler Stainless Vacuum 600ml', 'tumbler-stainless-vacuum-600ml', 'Menjaga suhu minuman dingin hingga 18 jam dan panas hingga 8 jam, lapisan powder-coat matte.', 189000.00, 32, NULL, 'active'),
(3, 'Dripper Kopi V60 Keramik 02', 'dripper-kopi-v60-keramik-02', 'Dripper keramik retensi panas stabil untuk ekstraksi pour-over 1 hingga 4 cangkir.', 145000.00, 15, NULL, 'active'),
(4, 'Jaket Coach Ripstop Stone', 'jaket-coach-ripstop-stone', 'Bahan nilon ripstop ringan, tahan angin, dengan furing jaring bernapas.', 315000.00, 11, NULL, 'active');

INSERT INTO `addresses` (`user_id`, `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default`) VALUES
(3, 'Bima Novrifa Ananditya', '081355551194', 'Jl. Teknik Kimia No. 12, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 1);
