# Website Resmi & WebGIS Negeri Latuhalat

Portal informasi dan Sistem Informasi Geografis (WebGIS) resmi
Negeri Latuhalat, Kecamatan Nusaniwe, Kota Ambon, Maluku.

Website menyajikan profil negeri, struktur pemerintahan, data kependudukan,
transparansi keuangan, potensi ekonomi (UMKM), pariwisata, budaya, berita,
agenda, galeri, dan peta interaktif fasilitas negeri.

## Fitur Utama

- Profil & Sejarah Negeri
- Struktur Pemerintahan (Raja, Saniri, Aparatur)
- Dokumen Pemerintahan
- Transparansi Keuangan (APBDes)
- Statistik & Data Penduduk
- Inventaris & Sarana Prasarana
- Bantuan Sosial (Bansos)
- Potensi, Pariwisata, Budaya, UMKM
- Berita, Agenda, Pengumuman
- Galeri Foto & Video
- WebGIS interaktif (Leaflet) dengan Layer Control
- Panel Admin (CRUD seluruh data)

## Persyaratan Sistem

- PHP 8.0+ (disarankan 8.2)
- MySQL / MariaDB 10.4+
- Apache dengan `mod_rewrite` aktif
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `gd`, `fileinfo`

Direkomendasikan menggunakan **XAMPP** atau **Laragon**.

## Instalasi (XAMPP / Laragon)

1. **Ekstrak** folder ini ke `htdocs/` (XAMPP) atau `www/` (Laragon), misal:
   `C:\xampp\htdocs\webgis-negeri-latuhalat\`.
2. **Jalankan** Apache dan MySQL dari panel XAMPP / Laragon.
3. **Buat database** melalui phpMyAdmin: `negeri_latuhalat_webgis`.
4. **Import** file `negeri_latuhalat_webgis.sql` ke database tersebut.
   Bila ada file `upgrade_negeri.sql`, import setelahnya.
5. **Salin** `.env.example` menjadi `.env` dan isi kredensial DB Anda
   (host, user, password, nama database, `BASE_URL`).
6. **Aktifkan `mod_rewrite`** di Apache (di XAMPP: `httpd.conf`, uncomment
   `LoadModule rewrite_module modules/mod_rewrite.so` dan pastikan
   `AllowOverride All` untuk direktori `htdocs`).
7. Buka `http://localhost/webgis-negeri-latuhalat/` di browser.

## Login Admin

Tombol login **tidak tampil** di halaman publik. Akses panel admin melalui
URL khusus:

- `http://localhost/webgis-negeri-latuhalat/admin`
- atau `http://localhost/webgis-negeri-latuhalat/login`

Kredensial default (silakan ganti setelah login pertama):

- Username: `admin`
- Password: sesuai yang di-seed pada `negeri_latuhalat_webgis.sql`

## Struktur Folder

```
webgis-negeri-latuhalat/
├── admin/                 Panel administrator (CRUD)
│   ├── includes/          Header/footer khusus admin
│   ├── index.php          Dashboard admin
│   ├── manage.php         Manajemen data utama
│   ├── manage_raja.php    CRUD data Raja
│   ├── manage_saniri.php  CRUD data Saniri
│   └── manage_dokumen.php CRUD dokumen pemerintahan
├── config/
│   ├── config.php         Konstanta aplikasi (BASE_URL, VILLAGE_NAME, dll)
│   └── database.php       Koneksi PDO ke MySQL
├── includes/
│   ├── header.php         <head>, font, Tailwind, Leaflet, Chart.js
│   ├── navbar.php         Navigasi utama (tanpa tombol Login publik)
│   └── footer.php         Penutup HTML + inisialisasi Lucide icon
├── uploads/               File upload (foto aparatur, dokumen, dll)
├── assets/                Aset statis kustom
├── index.php              Beranda
├── profil.php             Profil & sejarah
├── pemerintahan.php       Struktur pemerintahan
├── raja.php / saniri.php / aparatur.php
├── keuangan.php           Transparansi APBDes
├── penduduk.php           Data & statistik penduduk
├── inventaris.php / sarpras.php / bansos.php
├── umkm.php / potensi.php / pariwisata.php / budaya.php
├── berita.php / agenda.php / pengumuman.php
├── galeri.php / video.php / dokumen.php / faq.php / kontak.php
├── webgis.php             WebGIS interaktif
├── login.php              Form login admin (akses via /login atau /admin)
├── logout.php
├── 403.php / 404.php / 500.php
├── .htaccess              Routing bersih (/admin, /login) + keamanan
├── .env                   Kredensial (JANGAN commit)
├── negeri_latuhalat_webgis.sql
└── README.md
```

## Cara Menjalankan

Setelah instalasi:
1. Buka `http://localhost/webgis-negeri-latuhalat/` untuk portal publik.
2. Buka `http://localhost/webgis-negeri-latuhalat/admin` untuk panel admin.

## Konfigurasi

Semua konfigurasi ada di `.env` (dibaca oleh `config/config.php` dan
`config/database.php`). Variabel penting:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=negeri_latuhalat_webgis
DB_USER=root
DB_PASS=
BASE_URL=http://localhost/webgis-negeri-latuhalat/
```

## Keamanan

- Semua query menggunakan **PDO prepared statement**.
- Password admin disimpan dengan `password_hash()` (bcrypt).
- File `.env` dan `.htaccess` diblokir dari akses publik.
- Folder `uploads/` diproteksi `.htaccess` dari eksekusi PHP.

## Lisensi

Hak cipta © Pemerintah Negeri Latuhalat. Seluruh isi, data, dan identitas
visual adalah milik resmi Negeri Latuhalat. Dilarang mendistribusikan ulang
tanpa izin.
