-- ============================================================================
-- Sistem Informasi Akademik (SISFO Akademik) — CodeIgniter 4 + MySQL
-- Database: db_sisfo_akademik
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_sisfo_akademik`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_sisfo_akademik`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `krs`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `matakuliah`;
DROP TABLE IF EXISTS `prodi`;
DROP TABLE IF EXISTS `jurusan`;
DROP TABLE IF EXISTS `tahun_akademik`;
DROP TABLE IF EXISTS `dosen`;
DROP TABLE IF EXISTS `informasi`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `level` ENUM('admin', 'mahasiswa') NOT NULL DEFAULT 'admin',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jurusan` (
  `id_jurusan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_jurusan` VARCHAR(10) NOT NULL,
  `nama_jurusan` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_jurusan`),
  UNIQUE KEY `uq_jurusan_kode` (`kode_jurusan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `prodi` (
  `id_prodi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_prodi` VARCHAR(10) NOT NULL,
  `nama_prodi` VARCHAR(100) NOT NULL,
  `id_jurusan` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_prodi`),
  UNIQUE KEY `uq_prodi_kode` (`kode_prodi`),
  KEY `idx_prodi_jurusan` (`id_jurusan`),
  CONSTRAINT `fk_prodi_jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `matakuliah` (
  `kode_matakuliah` VARCHAR(15) NOT NULL,
  `nama_matakuliah` VARCHAR(120) NOT NULL,
  `sks` TINYINT UNSIGNED NOT NULL,
  `semester` TINYINT UNSIGNED NOT NULL,
  `id_prodi` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`kode_matakuliah`),
  KEY `idx_mk_prodi` (`id_prodi`),
  CONSTRAINT `fk_mk_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mahasiswa` (
  `nim` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `telepon` VARCHAR(30) NOT NULL,
  `tempat_lahir` VARCHAR(80) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
  `id_prodi` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`nim`),
  KEY `idx_mhs_prodi` (`id_prodi`),
  CONSTRAINT `fk_mhs_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tahun_akademik` (
  `id_thn_akad` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tahun_akademik` VARCHAR(20) NOT NULL,
  `semester` ENUM('Ganjil', 'Genap') NOT NULL,
  `status` ENUM('Aktif', 'Tidak Aktif') NOT NULL DEFAULT 'Tidak Aktif',
  PRIMARY KEY (`id_thn_akad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `krs` (
  `id_krs` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_thn_akad` INT UNSIGNED NOT NULL,
  `nim` VARCHAR(20) NOT NULL,
  `kode_matakuliah` VARCHAR(15) NOT NULL,
  `nilai` VARCHAR(2) NULL,
  PRIMARY KEY (`id_krs`),
  UNIQUE KEY `uq_krs_unique` (`id_thn_akad`, `nim`, `kode_matakuliah`),
  KEY `idx_krs_nim` (`nim`),
  KEY `idx_krs_mk` (`kode_matakuliah`),
  CONSTRAINT `fk_krs_thn` FOREIGN KEY (`id_thn_akad`) REFERENCES `tahun_akademik` (`id_thn_akad`) ON DELETE CASCADE,
  CONSTRAINT `fk_krs_mhs` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE,
  CONSTRAINT `fk_krs_mk` FOREIGN KEY (`kode_matakuliah`) REFERENCES `matakuliah` (`kode_matakuliah`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dosen` (
  `nidn` VARCHAR(20) NOT NULL,
  `nama_dosen` VARCHAR(120) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `telp` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`nidn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `informasi` (
  `id_info` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul_info` VARCHAR(150) NOT NULL,
  `isi_info` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_info`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA (Password semua akun demo: password123)
-- ============================================================================

INSERT INTO `users` (`username`, `email`, `password_hash`, `nama_lengkap`, `level`) VALUES
('admin', 'admin@sisfo.local', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 'Administrator Akademik', 'admin'),
('bima', 'bima@sisfo.local', '$2y$12$WhlbMSRDwkIn5fbGSbp1mubmQ7wVJW8bJ67yj5zcFHnEzV/AjqeSu', 'Bima Novrifa Ananditya', 'mahasiswa');

INSERT INTO `jurusan` (`kode_jurusan`, `nama_jurusan`) VALUES
('FTEIC', 'Teknologi Elektro dan Informatika Cerdas'),
('FSAD', 'Sains dan Analitika Data');

INSERT INTO `prodi` (`kode_prodi`, `nama_prodi`, `id_jurusan`) VALUES
('IF', 'Teknik Informatika', 1),
('SI', 'Sistem Informasi', 1),
('TI', 'Teknologi Informasi', 1),
('MAT', 'Matematika', 2);

INSERT INTO `matakuliah` (`kode_matakuliah`, `nama_matakuliah`, `sks`, `semester`, `id_prodi`) VALUES
('EF234401', 'Pemrograman Berbasis Kerangka Kerja', 3, 4, 1),
('EF234402', 'Manajemen Basis Data', 3, 4, 1),
('EF234403', 'Pemrograman Web', 3, 4, 1),
('EF234404', 'Rekayasa Perangkat Lunak', 3, 4, 1),
('ES234401', 'Analisis dan Perancangan Sistem', 4, 4, 2);

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `alamat`, `email`, `telepon`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `id_prodi`) VALUES
('5025241194', 'Bima Novrifa Ananditya', 'Jl. Teknik Kimia, Keputih, Surabaya', 'bima.ananditya@student.its.ac.id', '081355551194', 'Surabaya', '2006-11-12', 'Laki-laki', 1),
('5025241102', 'Nadia Putri Rahmawati', 'Jl. Gebang Lor, Sukolilo, Surabaya', 'nadia.rahmawati@student.its.ac.id', '081234561102', 'Malang', '2006-04-18', 'Perempuan', 1),
('5026241045', 'Dimas Pratama Nugroho', 'Jl. Mulyosari Tengah, Surabaya', 'dimas.nugroho@student.its.ac.id', '081298761045', 'Sidoarjo', '2005-09-23', 'Laki-laki', 2);

INSERT INTO `tahun_akademik` (`tahun_akademik`, `semester`, `status`) VALUES
('2025/2026', 'Ganjil', 'Tidak Aktif'),
('2025/2026', 'Genap', 'Aktif');

INSERT INTO `krs` (`id_thn_akad`, `nim`, `kode_matakuliah`, `nilai`) VALUES
(2, '5025241194', 'EF234401', 'A'),
(2, '5025241194', 'EF234402', 'A'),
(2, '5025241194', 'EF234403', 'B'),
(2, '5025241102', 'EF234401', 'A'),
(2, '5025241102', 'EF234404', 'B'),
(2, '5026241045', 'ES234401', 'A');

INSERT INTO `dosen` (`nidn`, `nama_dosen`, `alamat`, `jenis_kelamin`, `email`, `telp`) VALUES
('0012058001', 'Dr. Ir. Hendra Kusuma, M.Kom.', 'Perumahan Dosen ITS Blok C-12, Surabaya', 'Laki-laki', 'hendra.kusuma@its.ac.id', '081133445501'),
('0024088502', 'Rina Widyastuti, S.Kom., M.Sc.', 'Jl. Dharmahusada Indah, Surabaya', 'Perempuan', 'rina.widyastuti@its.ac.id', '081133445502');

INSERT INTO `informasi` (`judul_info`, `isi_info`) VALUES
('Jadwal Pengisian KRS Semester Genap 2025/2026', 'Mahasiswa diharapkan melengkapi rencana studi melalui menu KRS sebelum masa perwalian berakhir.'),
('Batas Input Nilai Akhir Semester', 'Dosen pengampu mata kuliah diharapkan menyelesaikan input nilai akhir melalui menu Input Nilai tepat waktu.');
