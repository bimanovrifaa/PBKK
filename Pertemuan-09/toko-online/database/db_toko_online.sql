-- ============================================================================
-- Toko Online — CodeIgniter 4 + MySQL (PBKK Pertemuan 10)
-- Database: db_toko_online
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_toko_online`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_toko_online`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `tb_pesanan`;
DROP TABLE IF EXISTS `tb_invoice`;
DROP TABLE IF EXISTS `tb_barang`;
DROP TABLE IF EXISTS `tb_user`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `tb_user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(60) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id` TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=Customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_barang` (
  `id_brg` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_brg` VARCHAR(150) NOT NULL,
  `keterangan` TEXT NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `stok` INT UNSIGNED NOT NULL DEFAULT 0,
  `gambar` VARCHAR(255) NULL,
  PRIMARY KEY (`id_brg`),
  KEY `idx_barang_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_invoice` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `alamat` TEXT NOT NULL,
  `jasa_kirim` VARCHAR(40) NOT NULL DEFAULT 'JNE',
  `bank` VARCHAR(40) NOT NULL DEFAULT 'BCA',
  `tgl_pesan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `batas_bayar` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_pesanan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_invoice` INT UNSIGNED NOT NULL,
  `id_brg` INT UNSIGNED NOT NULL,
  `nama_brg` VARCHAR(150) NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pesanan_invoice` (`id_invoice`),
  CONSTRAINT `fk_pesanan_invoice` FOREIGN KEY (`id_invoice`) REFERENCES `tb_invoice` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pesanan_barang` FOREIGN KEY (`id_brg`) REFERENCES `tb_barang` (`id_brg`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data (Password akun demo: password123)
INSERT INTO `tb_user` (`nama`, `username`, `password_hash`, `role_id`) VALUES
('Admin Toko', 'admin', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 1),
('Bima Novrifa Ananditya', 'bima', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 2);

INSERT INTO `tb_barang` (`nama_brg`, `keterangan`, `kategori`, `harga`, `stok`, `gambar`) VALUES
('Headphone Bluetooth Studio H2', 'Audio jernih dengan baterai 30 jam dan bantalan telinga lembut.', 'Elektronik', 485000.00, 15, NULL),
('Smartwatch FitBand Pro', 'Monitor detak jantung, langkah harian, dan tahan air 5ATM.', 'Elektronik', 620000.00, 12, NULL),
('Kemeja Flanel Kotak Navy', 'Katun flanel tebal nyaman untuk kuliah dan aktivitas kasual.', 'Pakaian Pria', 185000.00, 24, NULL),
('Celana Chino Slim Charcoal', 'Bahan katun stretch ringan dengan potongan rapi.', 'Pakaian Pria', 210000.00, 18, NULL),
('Cardigan Rajut Ribbed Cream', 'Rajutan halus tidak panas, cocok dipadukan untuk gaya kasual.', 'Pakaian Wanita', 195000.00, 20, NULL),
('Jaket Hoodie Anak Katun Fleece', 'Lembut di kulit anak dengan ritsleting depan yang aman.', 'Pakaian Anak', 135000.00, 30, NULL),
('Matras Yoga Anti-Slip 6mm', 'Busa TPE padat ramah lingkungan lengkap dengan tali jinjing.', 'Peralatan Olahraga', 165000.00, 22, NULL),
('Sepatu Lari Ringan Stride X', 'Sol empuk responsif dengan upper mesh yang sejuk.', 'Peralatan Olahraga', 495000.00, 10, NULL);
