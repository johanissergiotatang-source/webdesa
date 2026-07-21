-- SQL Dump untuk Database WebGIS Negeri Latuhalat
-- Cocok untuk diimpor langsung melalui phpMyAdmin di XAMPP (MySQL/MariaDB)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `negeri_latuhalat_webgis`
--
CREATE DATABASE IF NOT EXISTS `negeri_latuhalat_webgis` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `negeri_latuhalat_webgis`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) NOT NULL,
  `namaLengkap` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `users`
INSERT INTO `users` (`id`, `username`, `password`, `role`, `namaLengkap`, `email`) VALUES
(1, 'admin', 'admin123', 'Administrator', 'Administrasi Negeri Latuhalat', 'admin@latuhalat.negeri.id'),
(2, 'operator', 'operator123', 'Operator Negeri', 'Ronal Suitela', 'ronal@latuhalat.negeri.id'),
(3, 'sekdes', 'sekdes123', 'Raja Negeri', 'Bpk. Audy Salhuteru, S.Sos', 'sekdes@latuhalat.negeri.id');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penduduk`
--
CREATE TABLE IF NOT EXISTS `penduduk` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nik` VARCHAR(20) NOT NULL UNIQUE,
  `nama` VARCHAR(150) NOT NULL,
  `jenisKelamin` VARCHAR(20) NOT NULL,
  `tempatLahir` VARCHAR(100) NOT NULL,
  `tanggalLahir` DATE NOT NULL,
  `agama` VARCHAR(50) NOT NULL,
  `statusKawin` VARCHAR(30) NOT NULL,
  `pekerjaan` VARCHAR(100) NOT NULL,
  `dusun` VARCHAR(100) NOT NULL,
  `rt` VARCHAR(10) NOT NULL,
  `rw` VARCHAR(10) NOT NULL,
  `bansosType` VARCHAR(50) NOT NULL DEFAULT 'Tidak Ada',
  `status` VARCHAR(20) NOT NULL DEFAULT 'Aktif',
  `klasifikasiSosial` VARCHAR(50) NOT NULL DEFAULT 'Mampu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `penduduk`
INSERT INTO `penduduk` (`id`, `nik`, `nama`, `jenisKelamin`, `tempatLahir`, `tanggalLahir`, `agama`, `statusKawin`, `pekerjaan`, `dusun`, `rt`, `rw`, `bansosType`, `status`, `klasifikasiSosial`) VALUES
(1, '8171011503850001', 'Johanis Lekatompessy', 'Laki-laki', 'Latuhalat', '1985-03-15', 'Kristen Protestan', 'Kawin', 'Nelayan', 'Dusun Namalatu', '001', '001', 'BLT Dana Desa', 'Aktif', 'Kurang Mampu'),
(2, '8171014408920002', 'Maria Souhoka', 'Perempuan', 'Ambon', '1992-08-04', 'Kristen Protestan', 'Kawin', 'Mengurus Rumah Tangga', 'Dusun Santai', '002', '001', 'PKH', 'Aktif', 'Kurang Mampu'),
(3, '8171011012780003', 'Hendrik Salhuteru', 'Laki-laki', 'Latuhalat', '1978-12-10', 'Kristen Protestan', 'Kawin', 'PNS', 'Dusun Seilale', '003', '002', 'Tidak Ada', 'Aktif', 'Mampu'),
(4, '8171015111950004', 'Martha Tuhuleruw', 'Perempuan', 'Latuhalat', '1995-11-11', 'Kristen Protestan', 'Belum Kawin', 'Wiraswasta (UMKM)', 'Dusun Namalatu', '001', '001', 'BPNT', 'Aktif', 'Kurang Mampu'),
(5, '8171010101600005', 'Willem Waas', 'Laki-laki', 'Ambon', '1960-01-01', 'Kristen Protestan', 'Cerai Mati', 'Pensiunan', 'Dusun Santai', '002', '001', 'BLT Dana Desa', 'Aktif', 'Kurang Mampu'),
(6, '8171010505900006', 'Albertus Latupeirissa', 'Laki-laki', 'Latuhalat', '1990-05-05', 'Kristen Protestan', 'Kawin', 'Nelayan Tradisional', 'Dusun Airlouw', '004', '002', 'BLT Dana Desa', 'Aktif', 'Kurang Mampu'),
(7, '8171014112880007', 'Elizabeth Lekatompessy', 'Perempuan', 'Latuhalat', '1988-12-01', 'Kristen Protestan', 'Belum Kawin', 'PNS Guru', 'Dusun Seilale', '002', '002', 'Tidak Ada', 'Aktif', 'Mampu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kk`
--
CREATE TABLE IF NOT EXISTS `kk` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomorKK` VARCHAR(20) NOT NULL UNIQUE,
  `namaKepala` VARCHAR(150) NOT NULL,
  `alamat` TEXT NOT NULL,
  `rt` VARCHAR(10) NOT NULL,
  `rw` VARCHAR(10) NOT NULL,
  `jumlahAnggota` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `kk`
INSERT INTO `kk` (`id`, `nomorKK`, `namaKepala`, `alamat`, `rt`, `rw`, `jumlahAnggota`) VALUES
(1, '8171011504100021', 'Johanis Lekatompessy', 'Jl. Raya Namalatu No. 12', '001', '001', 4),
(2, '8171010205090035', 'Hendrik Salhuteru', 'Jl. Pintu Kota Utama No. 8', '003', '002', 5),
(3, '8171010505120042', 'Willem Waas', 'Jl. Pantai Santai Gg. 1', '002', '001', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `aparatur`
--
CREATE TABLE IF NOT EXISTS `aparatur` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `nip` VARCHAR(50) DEFAULT '-',
  `foto` TEXT,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `aparatur`
INSERT INTO `aparatur` (`id`, `nama`, `jabatan`, `nip`, `foto`, `status`) VALUES
(1, 'Audy Salhuteru, S.Sos', 'Raja Negeri', '197208142001121002', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=256', 'Aktif'),
(2, 'Jeanne Lekatompessy, S.E', 'Sekretaris Negeri', '197904032009042003', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=256', 'Aktif'),
(3, 'Marcus Tuhuleruw', 'Kaur Negeri Keuangan', '-', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=256', 'Aktif'),
(4, 'Salomi Waas, A.Md', 'Kasi Negeri Pemerintahan', '-', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=256', 'Aktif'),
(5, 'Petrus Souhoka', 'Kaur Negeri Pembangunan', '-', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=256', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--
CREATE TABLE IF NOT EXISTS `berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `konten` TEXT NOT NULL,
  `foto` TEXT,
  `tanggal` DATE NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `author` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `berita`
INSERT INTO `berita` (`id`, `judul`, `slug`, `konten`, `foto`, `tanggal`, `kategori`, `author`) VALUES
(1, 'Festival Budaya Negeri Latuhalat Resmi Dibuka', 'festival-budaya-negeri-latuhalat-resmi-dibuka', 'Pemerintah Negeri Latuhalat secara resmi membuka Festival Budaya Latuhalat 2026. Acara ini diselenggarakan untuk merayakan warisan budaya leluhur Ambon Maluku, yang diisi dengan tarian Cakalele, tarian Lenso, dan pertunjukan musik Totobuang. Raja Negeri Audy Salhuteru menyampaikan bahwa festival ini ditujukan untuk mempromosikan pariwisata Latuhalat di kancah nasional maupun internasional sekaligus mempererat tali persaudaraan antar warga desa.', 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&q=80&w=600', '2026-07-10', 'Budaya & Wisata', 'Admin Desa'),
(2, 'Aksi Bersih Pantai Namalatu untuk Ekologi Laut Berkelanjutan', 'aksi-bersih-pantai-namalatu', 'Puluhan pemuda dan warga Negeri Latuhalat bergotong royong membersihkan area bibir Pantai Namalatu dari sampah plastik. Kegiatan yang diinisiasi oleh Karang Taruna ini juga didukung oleh Dinas Lingkungan Hidup Kota Ambon. Melalui gerakan ini diharapkan kesadaran masyarakat dalam membuang sampah pada tempatnya dapat meningkat demi menjaga keindahan pantai Latuhalat.', 'https://images.unsplash.com/photo-1618477388954-7852f32655ec?auto=format&fit=crop&q=80&w=600', '2026-07-05', 'Lingkungan', 'Operator'),
(3, 'Penyaluran Bantuan Langsung Tunai (BLT) Tahap II Sukses', 'penyaluran-blt-tahap-ii', 'Pemerintah Negeri Latuhalat menyalurkan BLT Dana Desa Tahap II Tahun Anggaran 2026 kepada keluarga penerima manfaat (KPM). Setiap penerima mendapatkan dana sebesar Rp 300.000,- yang dialokasikan untuk menopang kebutuhan pokok harian. Penyaluran berjalan dengan tertib bertempat di Aula Kantor Negeri Latuhalat dengan pengawasan langsung dari Babinsa dan Bhabinkamtibmas setempat.', 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&q=80&w=600', '2026-06-28', 'Pemerintahan', 'Admin Desa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `agenda`
--
CREATE TABLE IF NOT EXISTS `agenda` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT,
  `tanggal` DATE NOT NULL,
  `waktu` VARCHAR(100) NOT NULL,
  `lokasi` VARCHAR(255) NOT NULL,
  `pelaksana` VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `agenda`
INSERT INTO `agenda` (`id`, `judul`, `deskripsi`, `tanggal`, `waktu`, `lokasi`, `pelaksana`) VALUES
(1, 'Musyawarah Perencanaan Pembangunan Desa (Musrenbang Negeri)', 'Rapat koordinasi penyusunan Rencana Kerja Pemerintah (RKP) Negeri Latuhalat Tahun Anggaran berikutnya.', '2026-07-20', '09:00 - Selesai', 'Aula Kantor Negeri Latuhalat', 'Saniri Negeri (Saniri Negeri)'),
(2, 'Posyandu Balita dan Imunisasi Rutin Dusun Santai', 'Kegiatan bulanan pemeriksaan kesehatan, penimbangan berat badan, serta imunisasi anak di bawah lima tahun.', '2026-07-25', '08:00 - 12:00 WIT', 'Posyandu Dusun Santai', 'Kader Posyandu & Puskesmas Pembantu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `konten` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `pengumuman`
INSERT INTO `pengumuman` (`id`, `judul`, `konten`, `tanggal`, `status`) VALUES
(1, 'Pembaruan Data Kartu Keluarga untuk Integrasi Bansos', 'Diberitahukan kepada seluruh warga Negeri Latuhalat agar segera melakukan verifikasi dan pembaruan data Kartu Keluarga di Kantor Negeri paling lambat tanggal 31 Juli 2026. Persyaratan membawa KK asli, KTP asli, dan surat pengantar RT/RW. Hal ini penting untuk sinkronisasi database kesejahteraan sosial kementerian pusat.', '2026-07-12', 'Aktif'),
(2, 'Himbauan Waspada Cuaca Ekstrem Gelombang Tinggi Laut Ambon', 'Berdasarkan rilis BMKG Stasiun Meteorologi Ambon, diperkirakan terjadi cuaca ekstrem berupa angin kencang dan gelombang tinggi di perairan sekitar Pulau Ambon. Dihimbau kepada seluruh Nelayan Negeri Latuhalat untuk sementara membatasi aktivitas melaut di malam hari dan menambatkan perahu di tempat yang aman.', '2026-07-08', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `foto` TEXT,
  `tanggal` DATE NOT NULL,
  `deskripsi` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `galeri`
INSERT INTO `galeri` (`id`, `judul`, `foto`, `tanggal`, `deskripsi`) VALUES
(1, 'Pesona Sunset Pantai Pintu Kota', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=600', '2026-06-15', 'Salah satu landskap ikonik berupa tebing batu berlubang menyerupai gerbang atau pintu kota di tepian pantai Negeri Latuhalat.'),
(2, 'Kerja Bakti Bersama Warga Dusun Seilale', 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&q=80&w=600', '2026-06-20', 'Gotong royong membangun sarana jalan setapak perdesaan di Dusun Seilale.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `video`
--
CREATE TABLE IF NOT EXISTS `video` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `youtubeId` VARCHAR(50) NOT NULL,
  `tanggal` DATE NOT NULL,
  `deskripsi` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `video`
INSERT INTO `video` (`id`, `judul`, `youtubeId`, `tanggal`, `deskripsi`) VALUES
(1, 'Profil Keindahan dan Wisata Negeri Latuhalat Ambon', 'dQw4w9WgXcQ', '2026-05-10', 'Dokumenter pesona alam bawah laut, budaya pesisir, dan keramahan warga Negeri Latuhalat.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wisata`
--
CREATE TABLE IF NOT EXISTS `wisata` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT,
  `lokasi` VARCHAR(255) NOT NULL,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8),
  `foto` TEXT,
  `tiketMasuk` VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `wisata`
INSERT INTO `wisata` (`id`, `nama`, `deskripsi`, `lokasi`, `latitude`, `longitude`, `foto`, `tiketMasuk`) VALUES
(1, 'Pantai Namalatu', 'Pantai legendaris dengan bebatuan karang eksotis, pohon kelapa yang teduh, dan pemandangan menghadap langsung ke Laut Banda. Sangat terkenal untuk menikmati kelapa muda dan rujak Ambon.', 'Negeri Latuhalat, Ambon', -3.76950000, 128.12510000, 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600', 'Rp 5.000,-'),
(2, 'Pintu Kota Latuhalat', 'Tebing karang yang menjorok ke laut dan memiliki lubang besar di tengahnya akibat abrasi air laut selama berabad-abad. Menjadi spot foto paling ikonik di Kota Ambon.', 'Dusun Airlouw, Latuhalat', -3.77120000, 128.11520000, 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&q=80&w=600', 'Rp 7.500,-'),
(3, 'Pantai Santai', 'Pantai berpasir putih bersih dengan ombak tenang yang sangat cocok untuk berenang dan bersantai bersama keluarga. Terdapat banyak gazebo tradisional di sepanjang pantai.', 'Negeri Latuhalat', -3.76540000, 128.13680000, 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&q=80&w=600', 'Rp 5.000,-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `umkm`
--
CREATE TABLE IF NOT EXISTS `umkm` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT,
  `namaPemilik` VARCHAR(150) NOT NULL,
  `kontak` VARCHAR(50),
  `kategori` VARCHAR(100),
  `produkUtama` VARCHAR(150),
  `foto` TEXT,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `umkm`
INSERT INTO `umkm` (`id`, `nama`, `deskripsi`, `namaPemilik`, `kontak`, `kategori`, `produkUtama`, `foto`, `latitude`, `longitude`) VALUES
(1, 'Sagu Tumbu Latuhalat Mandiri', 'Produksi sagu tumbu tradisional khas Maluku yang terbuat dari campuran sagu, kenari, dan gula merah kualitas premium tanpa pengawet.', 'Ibu Els Lekatompessy', '0812-3456-7890', 'Kuliner', 'Sagu Tumbu Kenari', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&q=80&w=400', -3.76780000, 128.12850000),
(2, 'Kerajinan Kulit Kerang Seilale', 'Workshop kerajinan tangan yang memanfaatkan limbah kulit kerang laut menjadi aksesoris, hiasan dinding, bingkai foto, dan souvenir bernilai seni tinggi.', 'Bpk. Ronald Waas', '0821-9876-5432', 'Kerajinan', 'Hiasan Dinding Kulit Kerang', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=400', -3.76310000, 128.13940000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `potensi`
--
CREATE TABLE IF NOT EXISTS `potensi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT,
  `kategori` VARCHAR(100),
  `foto` TEXT,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `potensi`
INSERT INTO `potensi` (`id`, `nama`, `deskripsi`, `kategori`, `foto`, `latitude`, `longitude`) VALUES
(1, 'Perikanan Tangkap Tuna & Cakalang', 'Negeri Latuhalat terletak di pesisir Laut Banda yang kaya akan sumber daya ikan. Nelayan setempat memiliki keahlian melaut tradisional yang andal dan menyumbangkan hasil tangkapan tuna kualitas ekspor.', 'Kelautan & Perikanan', 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&q=80&w=600', -3.77500000, 128.12000000),
(2, 'Budidaya Cengkeh & Pala', 'Komoditas rempah-rempah yang menjadi identitas historis Kepulauan Maluku tumbuh subur di wilayah perbukitan Latuhalat, dikelola secara turun-temurun oleh perkebunan rakyat.', 'Pertanian & Perkebunan', 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&q=80&w=600', -3.75500000, 128.12500000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keuangan`
--
CREATE TABLE IF NOT EXISTS `keuangan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `jenis` VARCHAR(20) NOT NULL,
  `tahun` INT NOT NULL,
  `rincian` VARCHAR(255) NOT NULL,
  `jumlah` BIGINT NOT NULL,
  `kategori` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `keuangan`
INSERT INTO `keuangan` (`id`, `jenis`, `tahun`, `rincian`, `jumlah`, `kategori`) VALUES
(1, 'Pendapatan', 2026, 'Dana Desa (DD) Pusat', 1250000000, 'Transfer'),
(2, 'Pendapatan', 2026, 'Alokasi Dana Desa (ADD) Kota', 850000000, 'Transfer'),
(3, 'Pendapatan', 2026, 'Pendapatan Asli Desa (PADes)', 120000000, 'Pendapatan Asli'),
(4, 'Belanja', 2026, 'Pembangunan Jalan Rabat & Selokan', 750000000, 'Pembangunan'),
(5, 'Belanja', 2026, 'Penyelenggaraan Pemerintahan Negeri', 620000000, 'Pemerintahan'),
(6, 'Belanja', 2026, 'Pembinaan Kemasyarakatan & Budaya', 280000000, 'Pembinaan'),
(7, 'Belanja', 2026, 'Penanggulangan Bencana & Darurat', 150000000, 'Darurat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventaris`
--
CREATE TABLE IF NOT EXISTS `inventaris` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `namaBarang` VARCHAR(255) NOT NULL,
  `kodeBarang` VARCHAR(100) NOT NULL UNIQUE,
  `jumlah` INT NOT NULL,
  `kondisi` VARCHAR(50) NOT NULL,
  `tanggalPerolehan` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `inventaris`
INSERT INTO `inventaris` (`id`, `namaBarang`, `kodeBarang`, `jumlah`, `kondisi`, `tanggalPerolehan`) VALUES
(1, 'Laptop ASUS Core i5 - Operator', 'INV-DL-2024-001', 2, 'Baik', '2024-05-12'),
(2, 'Kursi Kantor Aula Desa', 'INV-DL-2023-015', 100, 'Baik', '2023-08-20'),
(3, 'Proyektor Epson EB-X06', 'INV-DL-2025-004', 1, 'Perbaikan', '2025-03-10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sarana_prasarana`
--
CREATE TABLE IF NOT EXISTS `sarana_prasarana` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `jenis` VARCHAR(100) NOT NULL,
  `alamat` TEXT NOT NULL,
  `deskripsi` TEXT,
  `foto` TEXT,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `sarana_prasarana`
INSERT INTO `sarana_prasarana` (`id`, `nama`, `jenis`, `alamat`, `deskripsi`, `foto`, `latitude`, `longitude`) VALUES
(1, 'Puskesmas Pembantu (Pustu) Latuhalat', 'Kesehatan', 'Jl. Utama Latuhalat', 'Fasilitas kesehatan tingkat pertama melayani pengobatan dasar umum, ibu hamil, dan posyandu.', 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=400', -3.76600000, 128.13000000),
(2, 'SD Negeri 1 Latuhalat', 'Pendidikan', 'Jl. Sekolah Negeri Latuhalat', 'Sekolah dasar negeri tertua di desa dengan kualitas pendidik berlisensi nasional.', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=400', -3.76400000, 128.12800000),
(3, 'Gereja Protestan Maluku (GPM) Ebenhaezer', 'Tempat Ibadah', 'Pusat Negeri Latuhalat', 'Gereja utama jemaat GPM Latuhalat, menjadi simbol kerukunan dan pusat kegiatan kerohanian umat kristiani.', 'https://images.unsplash.com/photo-1548625361-155deee223c0?auto=format&fit=crop&q=80&w=400', -3.76550000, 128.12720000),
(4, 'Kantor Pemerintah Negeri Latuhalat', 'Pemerintahan', 'Jl. Raya Latuhalat No. 1', 'Kantor administrasi pemerintahan desa dipimpin oleh Raja/Kepala Negeri Latuhalat.', 'https://images.unsplash.com/photo-1577086664693-894d8405334a?auto=format&fit=crop&q=80&w=400', -3.76590000, 128.12780000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `faq`
--
CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pertanyaan` TEXT NOT NULL,
  `jawaban` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `faq`
INSERT INTO `faq` (`id`, `pertanyaan`, `jawaban`) VALUES
(1, 'Di mana letak administratif Negeri Latuhalat?', 'Negeri Latuhalat secara administratif berada di Kecamatan Nusaniwe, Kota Ambon, Provinsi Maluku. Berjarak sekitar 16 km dari pusat kota Ambon.'),
(2, 'Bagaimana cara mengajukan Surat Keterangan Domisili atau Usaha?', 'Warga cukup mendatangi Kantor Negeri Latuhalat dengan membawa dokumen persyaratan berupa fotokopi KK, KTP, dan surat pengantar dari RT/RW setempat. Layanan administrasi ini tidak dipungut biaya (Gratis).'),
(3, 'Apa keunikan budaya lokal di Negeri Latuhalat?', 'Latuhalat dikenal memiliki ikatan adat yang kuat, upacara Cuci Negeri, kesenian tari Lenso dan tarian perang Cakalele, serta kearifan lokal Sasi Laut (larangan mengambil hasil laut dalam kurun waktu tertentu demi kelestarian alam).');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gis_boundaries`
--
CREATE TABLE IF NOT EXISTS `gis_boundaries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `geojson` LONGTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `gis_boundaries`
INSERT INTO `gis_boundaries` (`id`, `geojson`) VALUES
(1, '{"type":"FeatureCollection","features":[{"type":"Feature","properties":{"name":"Batas Wilayah Negeri Latuhalat","fill":"#0ea5e9","fillOpacity":0.15,"stroke":"#0284c7","strokeWidth":3},"geometry":{"type":"Polygon","coordinates":[[[128.11,-3.755],[128.12,-3.75],[128.13,-3.75],[128.145,-3.755],[128.148,-3.76],[128.142,-3.77],[128.132,-3.774],[128.12,-3.776],[128.112,-3.775],[128.105,-3.768],[128.11,-3.755]]]}}]}');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelembagaan`
--
CREATE TABLE IF NOT EXISTS `kelembagaan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(150) NOT NULL,
  `ketua` VARCHAR(150) NOT NULL,
  `sk` VARCHAR(100) NOT NULL,
  `jumlahAnggota` INT NOT NULL DEFAULT 0,
  `masaJabatan` VARCHAR(100) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `kelembagaan`
INSERT INTO `kelembagaan` (`id`, `nama`, `kategori`, `ketua`, `sk`, `jumlahAnggota`, `masaJabatan`, `status`) VALUES
(1, 'Tim Penggerak PKK Latuhalat', 'Kelembagaan Adat & Perempuan', 'Ibu Martha Salhuteru', '140/01/SK-PKK/2024', 25, '2024-2029', 'Aktif'),
(2, 'Karang Taruna Pattimura Latuhalat', 'Kelembagaan Kepemudaan', 'Bung Ronald Lekatompessy', '140/05/SK-KT/2023', 45, '2023-2028', 'Aktif'),
(3, 'Kelompok Tani Lestari Mandiri', 'Lembaga Tani & Nelayan', 'Bpk. Johanis Waas', '140/09/SK-TANI/2022', 18, '2022-2027', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `aset`
--
CREATE TABLE IF NOT EXISTS `aset` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pemilik` VARCHAR(100) NOT NULL,
  `nama` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(150) NOT NULL,
  `nilai` DOUBLE NOT NULL DEFAULT 0,
  `kondisi` VARCHAR(100) NOT NULL,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8),
  `foto` TEXT,
  `deskripsi` TEXT,
  `riwayat` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `aset`
INSERT INTO `aset` (`id`, `pemilik`, `nama`, `kategori`, `nilai`, `kondisi`, `latitude`, `longitude`, `foto`, `deskripsi`, `riwayat`) VALUES
(1, 'Pemerintah Negeri', 'Lahan Kantor Negeri & Lapangan Merdeka', 'Tanah & Lahan', 750000000, 'Sangat Baik', -3.76590000, 128.12780000, 'https://images.unsplash.com/photo-1577086664693-894d8405334a?auto=format&fit=crop&q=80&w=400', 'Lahan strategis milik pemerintah negeri digunakan untuk kantor administrasi desa dan sarana olahraga umum warga.', 'Hibah Adat Swadaya Leluhur 1952'),
(2, 'Saniri Negeri (Adat)', 'Baileo Negeri Adat Latuhalat', 'Gedung & Bangunan', 1200000000, 'Baik', -3.76510000, 128.12650000, 'https://images.unsplash.com/photo-1548625361-155deee223c0?auto=format&fit=crop&q=80&w=400', 'Rumah adat Baileo pusaka budaya adat tempat pelantikan Raja, musyawarah besar saniri negeri, dan sasi.', 'Restorasi Swadaya Dinas Kebudayaan 2018');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelayanan`
--
CREATE TABLE IF NOT EXISTS `pelayanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `namaLengkap` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(20) NOT NULL,
  `tipeSurat` VARCHAR(150) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Menunggu',
  `keterangan` TEXT,
  `tanggalSelesai` VARCHAR(50) NOT NULL DEFAULT '-',
  `dokumenSyarat` VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `pelayanan`
INSERT INTO `pelayanan` (`id`, `namaLengkap`, `nik`, `tipeSurat`, `status`, `keterangan`, `tanggalSelesai`, `dokumenSyarat`) VALUES
(1, 'Johanis Lekatompessy', '8171011503850001', 'Surat Keterangan Usaha (SKU)', 'Selesai', 'Penerbitan untuk syarat pengajuan modal usaha warung kelontong', '2026-07-15', 'Fotokopi KK dan KTP'),
(2, 'Maria Souhoka', '8171014408920002', 'Surat Keterangan Tidak Mampu (SKTM)', 'Diproses', 'Dalam verifikasi lapangan tim kesejahteraan sosial desa', '-', 'Surat Pengantar RT');

-- --------------------------------------------------------

--
-- Struktur dari tabel `arsip`
--
CREATE TABLE IF NOT EXISTS `arsip` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(150) NOT NULL,
  `nomor` VARCHAR(100) NOT NULL,
  `tanggal` DATE NOT NULL,
  `deskripsi` TEXT,
  `fileUrl` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `arsip`
INSERT INTO `arsip` (`id`, `judul`, `kategori`, `nomor`, `tanggal`, `deskripsi`, `fileUrl`) VALUES
(1, 'SK Pengangkatan Staf Urusan Pemerintahan Negeri', 'SK Raja', '140/03/SK-PEM/2025', '2025-01-02', 'Pengangkatan resmi staf pembantu administrasi urusan kependudukan dan pertanahan.', 'SK_Aparatur_Pemerintahan_2025.pdf'),
(2, 'Peraturan Negeri Tentang Kelestarian Lingkungan Laut (Sasi)', 'Peraturan Negeri', '02 Tahun 2024', '2024-04-10', 'Regulasi perlindungan ekosistem pesisir terumbu karang pantai Namalatu dan sasi tahunan.', 'Perneg_Kelestarian_Sasi_Laut_2024.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `logs`
--
CREATE TABLE IF NOT EXISTS `logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user` VARCHAR(100) NOT NULL,
  `role` VARCHAR(100) NOT NULL,
  `aksi` TEXT NOT NULL,
  `waktu` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `logs`
INSERT INTO `logs` (`id`, `user`, `role`, `aksi`, `waktu`) VALUES
(1, 'admin', 'Administrator', 'Inisialisasi sistem database kependudukan terpadu', '2026-07-15 12:00'),
(2, 'operator', 'Operator Negeri', 'Melakukan pembaharuan data kependudukan Johanis Lekatompessy', '2026-07-15 14:30');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
