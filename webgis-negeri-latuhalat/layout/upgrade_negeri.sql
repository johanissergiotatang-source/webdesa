-- =====================================================================
-- UPGRADE PATCH: WebGIS Negeri Latuhalat (Pemerintahan Negeri Maluku)
-- Jalankan di phpMyAdmin SETELAH mengimpor negeri_latuhalat_webgis.sql
-- Aman dijalankan berulang (IF NOT EXISTS / IGNORE).
-- =====================================================================

USE `negeri_latuhalat_webgis`;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- -------------------------------------------------------------
-- 1. Perbarui tabel USERS: tambah kolom keamanan & audit
-- -------------------------------------------------------------
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `password_hash` VARCHAR(255) NULL AFTER `password`,
  ADD COLUMN IF NOT EXISTS `foto` VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS `nama` VARCHAR(150) NULL,
  ADD COLUMN IF NOT EXISTS `last_login_at` DATETIME NULL,
  ADD COLUMN IF NOT EXISTS `last_login_ip` VARCHAR(64) NULL,
  ADD COLUMN IF NOT EXISTS `failed_attempts` INT NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `locked_until` DATETIME NULL,
  ADD COLUMN IF NOT EXISTS `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN IF NOT EXISTS `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Ganti label role default agar konsisten dengan Pemerintahan Negeri
UPDATE `users` SET `role` = 'Raja Negeri' WHERE `role` IN ('Kepala Desa','Raja');
UPDATE `users` SET `role` = 'Operator Negeri' WHERE `role` = 'Operator Desa';
UPDATE `users` SET `nama` = COALESCE(`nama`, `namaLengkap`) WHERE `nama` IS NULL;

-- Sinkron hash bcrypt valid untuk password default (admin123 / operator123 / kades123)
UPDATE `users` SET `password_hash` = '$2y$12$H6hIAlkK2A2GyZv9HEacDuMKcnzlZyzbsgDFQhfaBCLRtCV0bzUZG' WHERE `username`='admin' AND (`password_hash` IS NULL OR `password_hash` = '' OR `password_hash` NOT LIKE '$2y$%');
UPDATE `users` SET `password_hash` = '$2y$12$Lijd.1mT8gUFuWrC7La/qelpsq/P/Y5JUhrR.ryeazNGUOeqH4Kj.' WHERE `username`='operator' AND (`password_hash` IS NULL OR `password_hash` = '' OR `password_hash` NOT LIKE '$2y$%');
UPDATE `users` SET `password_hash` = '$2y$12$Aj2ywXDjcxhtgvc65ERJzejgFPkX22KBFmlOL8PnEvbGyPgZi9nJa' WHERE `username`='kades' AND (`password_hash` IS NULL OR `password_hash` = '' OR `password_hash` NOT LIKE '$2y$%');

-- -------------------------------------------------------------
-- 2. Tabel SOA (rumpun marga adat)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `soa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL UNIQUE,
  `kepala_soa` VARCHAR(150) NULL,
  `deskripsi` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `soa` (`nama`, `kepala_soa`, `deskripsi`) VALUES
  ('Soa Salhuteru','Bpk. Yosep Salhuteru','Marga pemimpin (Latu) Negeri Latuhalat'),
  ('Soa Lekatompessy','Bpk. Daniel Lekatompessy','Marga adat utama Negeri Latuhalat'),
  ('Soa Souhoka','Bpk. Petrus Souhoka','Marga penjaga pertanahan / dati'),
  ('Soa Waas','Bpk. Willem Waas','Marga penjaga wilayah pesisir');

-- -------------------------------------------------------------
-- 3. Tabel RAJA NEGERI (profil raja aktif)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `raja_negeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `gelar_adat` VARCHAR(100) NULL,
  `foto` VARCHAR(255) NULL,
  `sambutan` TEXT NULL,
  `visi` TEXT NULL,
  `misi` TEXT NULL,
  `program_kerja` TEXT NULL,
  `masa_jabatan_mulai` DATE NULL,
  `masa_jabatan_akhir` DATE NULL,
  `sk_pengangkatan` VARCHAR(255) NULL,
  `status` ENUM('Aktif','Purna Tugas','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  INDEX `idx_raja_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `raja_negeri` (`id`,`nama`,`gelar_adat`,`sambutan`,`visi`,`misi`,`program_kerja`,`masa_jabatan_mulai`,`masa_jabatan_akhir`,`status`) VALUES
(1,'Bpk. Audy Salhuteru, S.Sos','Upu Latu Negeri Latuhalat',
 'Salam sejahtera bagi kita semua. Selamat datang di Portal Resmi Negeri Latuhalat. Kami berkomitmen menghadirkan pemerintahan yang transparan, akuntabel, serta berpijak pada nilai adat dan hukum Negara Kesatuan Republik Indonesia.',
 'Terwujudnya Negeri Latuhalat yang maju, mandiri, berbudaya, dan sejahtera berlandaskan adat dan iman.',
 '1. Menegakkan tata pemerintahan negeri yang bersih dan transparan.
2. Melestarikan adat, budaya, dan hukum adat Negeri Latuhalat.
3. Meningkatkan kualitas pendidikan, kesehatan, dan ekonomi masyarakat.
4. Mengembangkan potensi pariwisata bahari dan UMKM lokal.
5. Menjaga kelestarian sumber daya alam melalui sasi laut dan darat.',
 '- Digitalisasi pelayanan administrasi Negeri
- Revitalisasi baileo dan situs adat
- Pemberdayaan UMKM ibu-ibu Negeri
- Program bank sampah dan bersih pantai
- Beasiswa anak Negeri',
 '2023-01-15','2029-01-14','Aktif');

-- -------------------------------------------------------------
-- 4. RIWAYAT RAJA (histori raja terdahulu)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `raja_riwayat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `foto` VARCHAR(255) NULL,
  `masa_jabatan_mulai` DATE NULL,
  `masa_jabatan_akhir` DATE NULL,
  `catatan` TEXT NULL,
  `sk_pengangkatan` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `raja_riwayat` (`id`,`nama`,`masa_jabatan_mulai`,`masa_jabatan_akhir`,`catatan`) VALUES
(1,'Bpk. Y. Salhuteru (Alm)','1998-01-01','2005-12-31','Raja Negeri periode reformasi.'),
(2,'Bpk. J. Lekatompessy','2006-01-01','2016-12-31','Membuka jalan pariwisata Namalatu.'),
(3,'Bpk. M. Souhoka, S.E','2017-01-01','2022-12-31','Digitalisasi arsip Negeri.');

-- -------------------------------------------------------------
-- 5. SANIRI NEGERI
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `saniri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL COMMENT 'Ketua, Wakil Ketua, Sekretaris, Anggota',
  `soa_id` INT NULL,
  `komisi` VARCHAR(100) NULL,
  `biodata` TEXT NULL,
  `foto` VARCHAR(255) NULL,
  `sk_pengangkatan` VARCHAR(255) NULL,
  `dokumen_pendukung` VARCHAR(255) NULL,
  `masa_jabatan_mulai` DATE NULL,
  `masa_jabatan_akhir` DATE NULL,
  `status` ENUM('Aktif','Tidak Aktif','Purna Tugas') NOT NULL DEFAULT 'Aktif',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  INDEX `idx_saniri_status` (`status`),
  INDEX `idx_saniri_soa` (`soa_id`),
  CONSTRAINT `fk_saniri_soa` FOREIGN KEY (`soa_id`) REFERENCES `soa`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `saniri` (`id`,`nama`,`jabatan`,`soa_id`,`komisi`,`biodata`,`masa_jabatan_mulai`,`masa_jabatan_akhir`,`status`) VALUES
(1,'Bpk. Yosep Salhuteru','Ketua Saniri Negeri',1,'Komisi A - Pemerintahan','Ketua Saniri sekaligus Kepala Soa Salhuteru.','2023-02-01','2028-01-31','Aktif'),
(2,'Ibu Rina Lekatompessy','Wakil Ketua Saniri',2,'Komisi B - Kesejahteraan','Aktivis PKK dan penggerak posyandu.','2023-02-01','2028-01-31','Aktif'),
(3,'Bpk. Daniel Lekatompessy','Sekretaris Saniri',2,'Sekretariat','Sekretaris merangkap notulis rapat Saniri.','2023-02-01','2028-01-31','Aktif'),
(4,'Bpk. Petrus Souhoka','Anggota Saniri',3,'Komisi C - Pertanahan Adat','Kepala Soa Souhoka penjaga pertanahan adat.','2023-02-01','2028-01-31','Aktif'),
(5,'Bpk. Willem Waas','Anggota Saniri',4,'Komisi D - Kelautan & Sasi','Kepala Soa Waas.','2023-02-01','2028-01-31','Aktif');

-- Riwayat pergantian saniri
CREATE TABLE IF NOT EXISTS `saniri_riwayat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `saniri_id` INT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL,
  `masa_jabatan_mulai` DATE NULL,
  `masa_jabatan_akhir` DATE NULL,
  `alasan_berhenti` VARCHAR(255) NULL,
  `keterangan` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_sanriw_saniri` (`saniri_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 6. DOKUMEN PEMERINTAHAN
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `dokumen_pemerintahan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `kategori` ENUM(
    'Peraturan Negeri','Keputusan Raja','Keputusan Saniri',
    'RPJM Negeri','RKP Negeri','APB Negeri','SOP',
    'Surat Edaran','Dokumen Musyawarah Negeri','Berita Acara','Lainnya'
  ) NOT NULL DEFAULT 'Lainnya',
  `nomor_dokumen` VARCHAR(100) NULL,
  `tahun` INT NULL,
  `deskripsi` TEXT NULL,
  `file` VARCHAR(255) NOT NULL COMMENT 'Nama file di /uploads/dokumen',
  `file_mime` VARCHAR(100) NULL,
  `file_size` INT NULL,
  `unduhan` INT NOT NULL DEFAULT 0,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  INDEX `idx_dok_kategori` (`kategori`),
  INDEX `idx_dok_tahun` (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `dokumen_pemerintahan`(`id`,`judul`,`kategori`,`nomor_dokumen`,`tahun`,`deskripsi`,`file`) VALUES
(1,'Peraturan Negeri Latuhalat Nomor 01 Tahun 2025 tentang APB Negeri','Peraturan Negeri','01/PN-LTH/2025',2025,'Peraturan Negeri terkait Anggaran Pendapatan dan Belanja Negeri Tahun 2025.','contoh-peraturan.pdf'),
(2,'Keputusan Raja Negeri Latuhalat Nomor 05 Tahun 2025','Keputusan Raja','05/KR-LTH/2025',2025,'Keputusan pengangkatan anggota Saniri Negeri masa bakti 2023-2028.','contoh-keputusan-raja.pdf'),
(3,'RPJM Negeri Latuhalat 2023-2029','RPJM Negeri','RPJMN-LTH/2023',2023,'Rencana Pembangunan Jangka Menengah Negeri periode kepemimpinan Raja Audy Salhuteru.','contoh-rpjm.pdf');

-- -------------------------------------------------------------
-- 7. ACTIVITY LOG (Audit Trail)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `username` VARCHAR(100) NULL,
  `role` VARCHAR(50) NULL,
  `action` VARCHAR(50) NOT NULL COMMENT 'login, logout, create, update, delete, download',
  `entity` VARCHAR(100) NULL COMMENT 'Nama tabel / modul',
  `entity_id` VARCHAR(50) NULL,
  `description` TEXT NULL,
  `ip_address` VARCHAR(64) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_log_user` (`user_id`),
  INDEX `idx_log_created` (`created_at`),
  INDEX `idx_log_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 8. Statistik pengunjung
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `visitor_stats` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `tanggal` DATE NOT NULL,
  `ip_address` VARCHAR(64) NULL,
  `halaman` VARCHAR(150) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_vs_tgl` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 9. Update label modul aparatur (Kepala Desa → Raja Negeri)
-- -------------------------------------------------------------
UPDATE `aparatur` SET `jabatan` = 'Raja Negeri'            WHERE `jabatan` LIKE '%Kepala Desa%' OR `jabatan` LIKE '%Kepala Desa (Raja)%';
UPDATE `aparatur` SET `jabatan` = 'Sekretaris Negeri'      WHERE `jabatan` LIKE '%Sekretaris Desa%';
UPDATE `aparatur` SET `jabatan` = REPLACE(`jabatan`,'Kaur','Kaur Negeri') WHERE `jabatan` LIKE 'Kaur %' AND `jabatan` NOT LIKE '%Negeri%';
UPDATE `aparatur` SET `jabatan` = REPLACE(`jabatan`,'Kasi','Kasi Negeri') WHERE `jabatan` LIKE 'Kasi %' AND `jabatan` NOT LIKE '%Negeri%';

COMMIT;
-- =====================================================================
-- SELESAI. Login default (harap segera ubah password):
--   admin    / admin123    (Administrator)
--   operator / operator123 (Operator Negeri)
--   kades    / kades123    (Raja Negeri)
-- =====================================================================
