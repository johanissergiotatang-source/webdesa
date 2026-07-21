-- Pastikan database aktif sebelum menjalankan
USE `negeri_latuhalat_webgis`;

-- ============================================================
-- Upgrade Skema DB - Perbaikan Error "Undefined array key"
-- Jalankan sekali via phpMyAdmin di database negeri_latuhalat_webgis
-- ============================================================


-- 0) Pastikan tabel settings ada (untuk konfigurasi umum spt whatsapp_number)
CREATE TABLE IF NOT EXISTS `settings` (
  `key`   VARCHAR(100) NOT NULL PRIMARY KEY,
  `value` TEXT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `settings` (`key`, `value`) VALUES
  ('whatsapp_number', '6282239716755'),
  ('village_name', 'Negeri Latuhalat'),
  ('village_region', 'Kec. Nusaniwe, Kota Ambon, Maluku');

-- 1) pengumuman: tambah kolom penulis
ALTER TABLE `pengumuman`
  ADD COLUMN IF NOT EXISTS `penulis` VARCHAR(100) NOT NULL DEFAULT 'Saniri Negeri';

-- 2) sarana_prasarana: tambah kolom kondisi
ALTER TABLE `sarana_prasarana`
  ADD COLUMN IF NOT EXISTS `kondisi` VARCHAR(30) NOT NULL DEFAULT 'Baik';

-- 3) keuangan: tambah kolom keterangan (deskripsi tambahan)
ALTER TABLE `keuangan`
  ADD COLUMN IF NOT EXISTS `keterangan` TEXT NULL;

-- Isi awal keterangan dari kolom rincian bila kosong
UPDATE `keuangan` SET `keterangan` = `rincian` WHERE `keterangan` IS NULL OR `keterangan` = '';

-- 4) video: tambah kolom file_path (untuk upload file video, tanpa URL YouTube)
ALTER TABLE `video`
  ADD COLUMN IF NOT EXISTS `file_path` VARCHAR(255) NULL AFTER `youtubeId`,
  ADD COLUMN IF NOT EXISTS `url` VARCHAR(500) NULL AFTER `file_path`;

-- Sinkronkan url dari youtubeId lama supaya tampilan tidak kosong
UPDATE `video` SET `url` = CONCAT('https://www.youtube.com/watch?v=', `youtubeId`)
  WHERE (`url` IS NULL OR `url` = '') AND `youtubeId` IS NOT NULL;

-- Perbarui nomor WhatsApp resmi Negeri Latuhalat (v3.1)
UPDATE `settings` SET `value` = '6282239716755'
  WHERE `key` = 'whatsapp_number';
