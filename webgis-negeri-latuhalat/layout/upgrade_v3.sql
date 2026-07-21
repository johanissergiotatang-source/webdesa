-- Pastikan database aktif sebelum menjalankan
USE `negeri_latuhalat_webgis`;

-- =============================================================
-- UPGRADE v3 — Modul tambahan
-- Jalankan SETELAH negeri_latuhalat_webgis.sql & upgrade_negeri.sql
-- Aman dijalankan berulang (IF NOT EXISTS).
-- =============================================================

-- 1) Kategori Dokumen -----------------------------------------
CREATE TABLE IF NOT EXISTS `dokumen_kategori` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `deskripsi` VARCHAR(255) NULL,
  `urutan` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `dokumen_kategori` (`nama`,`slug`,`urutan`) VALUES
 ('Peraturan Negeri','peraturan-negeri',1),
 ('SK Raja','sk-raja',2),
 ('RPJM Negeri','rpjm',3),
 ('RKP Negeri','rkp',4),
 ('APB Negeri','apbneg',5),
 ('Laporan','laporan',6),
 ('Musyawarah','musyawarah',7),
 ('Keuangan','keuangan',8);

-- Kolom tambahan pada dokumen_pemerintahan (aman jika sudah ada)
ALTER TABLE `dokumen_pemerintahan`
  ADD COLUMN IF NOT EXISTS `kategori_id` INT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `download_count` INT DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `deskripsi` TEXT NULL;

-- 2) Pengaduan Masyarakat -------------------------------------
CREATE TABLE IF NOT EXISTS `pengaduan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tiket` VARCHAR(20) NOT NULL UNIQUE,
  `nama` VARCHAR(120) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat` VARCHAR(255) NULL,
  `kategori` VARCHAR(80) NOT NULL,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL,
  `lokasi` VARCHAR(255) NULL,
  `latitude` DECIMAL(10,7) NULL,
  `longitude` DECIMAL(10,7) NULL,
  `status` ENUM('Menunggu Verifikasi','Diproses','Dalam Penanganan','Selesai','Ditolak')
      DEFAULT 'Menunggu Verifikasi',
  `pin` VARCHAR(60) NULL,
  `ip_address` VARCHAR(60) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (`status`), INDEX (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pengaduan_komentar` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengaduan_id` INT NOT NULL,
  `komentar` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL,
  `oleh` VARCHAR(100) NULL,
  `role` VARCHAR(40) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(`pengaduan_id`),
  CONSTRAINT `fk_pengaduan_komentar`
    FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Statistik Pengunjung -------------------------------------
CREATE TABLE IF NOT EXISTS `pengunjung_log` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `ip_address` VARCHAR(60) NULL,
  `user_agent` VARCHAR(255) NULL,
  `halaman` VARCHAR(255) NULL,
  `referer` VARCHAR(255) NULL,
  `session_hash` VARCHAR(64) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(`created_at`), INDEX(`session_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) Rate limit login -----------------------------------------
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `ip_address` VARCHAR(60) NOT NULL,
  `username` VARCHAR(120) NULL,
  `success` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(`ip_address`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5) Pengaturan situs (WhatsApp, dsb) -------------------------
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `k` VARCHAR(80) PRIMARY KEY,
  `v` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `pengaturan` (`k`,`v`) VALUES
 ('whatsapp_number','6282239716755'),
 ('whatsapp_greeting','Halo Admin Negeri Latuhalat,%0ASaya ingin menanyakan mengenai pelayanan.%0A%0ANama:%0AAlamat:%0AKeperluan:'),
 ('village_area_km2','5.20'),
 ('village_rt_rw','12 RT / 4 RW'),
 ('village_sekolah','5'),
 ('village_faskes','3'),
 ('village_ibadah','7');
