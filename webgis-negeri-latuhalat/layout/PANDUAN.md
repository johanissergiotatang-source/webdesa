# Panduan Penerapan Patch — WebGIS Negeri Latuhalat

Berkas ini menjelaskan apa yang perlu Anda ganti di proyek XAMPP Anda,
mengikuti daftar permintaan 1–15. Fokus paket patch ini adalah pekerjaan
**mekanis dan cepat menang** (poin 1, 2, sebagian 3, dan 15). Poin 4–14
adalah pengembangan fitur besar — saya berikan cetak biru per file, bukan
kode jadi, karena jumlahnya besar dan menyentuh skema DB.

---

## 1) Navbar — Hapus tombol "Login Admin"

**File:** `includes/navbar.php`

Ikuti instruksi di `includes/navbar.php.patch.txt`. Ada 2 lokasi (desktop &
mobile). Setelah patch:
- Halaman publik tidak lagi menampilkan tombol "Login Admin" atau "Portal".
- Admin yang sudah login masih melihat tombol "Panel" + "Logout".
- Menu tetap simetris (tombol login tidak diganti apapun; jarak antar menu
  konsisten karena hanya blok trailing yang dihapus).

## 2) Footer — Hapus seluruh isi footer

**File:** `includes/footer.php`  →  **timpa** dengan file
`includes/footer.php` di paket ini.

Kenapa tidak dihapus filenya? Karena 30+ halaman melakukan
`include 'includes/footer.php';`. Menghapus file → error PHP di semua
halaman. Penggantian isi menghilangkan seluruh copyright, "Download Source
Code", credit template BootstrapMade, link GitHub, demo, dsb.,
sambil tetap:
- me-load Lucide icon (agar seluruh icon `data-lucide` tetap tampil),
- menutup `</body></html>` yang dibuka di `includes/header.php`.

Tidak ada layout kosong yang tersisa karena elemen `<footer>` memang tidak
lagi dirender.

## 3) Login hanya via URL khusus `/admin` atau `/login`

**File:** `.htaccess` di root  →  timpa dengan `.htaccess` di paket ini.

Perubahan:
- `DirectoryIndex` diubah ke `index.php` saja (sebelumnya membuka
  `portal.php` lebih dulu — halaman "Portal Peran" yang seharusnya tidak
  jadi entry publik).
- `RewriteRule ^login/?$ login.php`
- `RewriteRule ^admin/?$ admin/index.php`
- Bonus opsional: `.php` disembunyikan dari URL publik.

Prasyarat: `mod_rewrite` aktif dan `AllowOverride All` untuk direktori
`htdocs`. Di XAMPP, edit `apache/conf/httpd.conf` bila belum aktif.

## 4) UI/UX — Konsistensi visual

Tidak ada patch mekanis; berikut checklist yang harus dikerjakan di
`includes/header.php` dan file halaman:
- **Warna** — sudah ada `tailwind.config` di `includes/header.php` dengan
  palet `brand.*`. Cari class hardcoded seperti `text-white`, `bg-slate-…`,
  hex mentah, dan ganti dengan token `brand-*`.
- **Font** — sudah standar `Inter` + `Space Grotesk` + `JetBrains Mono`.
  Cek halaman yang masih menggunakan font default.
- **Spasi & alignment** — audit `py-…`, `mb-…`, `space-y-…`; gunakan
  skala Tailwind default (4/6/8/10/12/16/20) daripada nilai acak.
- **Icon** — pakai Lucide (`<i data-lucide="…">`). Hilangkan icon Font
  Awesome bila masih tersisa.
- **Transisi** — tambahkan `transition-all duration-200 hover:…` pada
  card, tombol, tautan yang belum punya.
- **Hero animation** — tambahkan `animate-fade-in` / `animate-slide-up`
  kustom di header (Tailwind CDN Anda perlu di-extend `keyframes`).

## 5) WebGIS — Layer Control lengkap

**File:** `webgis.php`

Tambahkan Leaflet **LayerGroup** untuk tiap kategori, lalu daftarkan ke
`L.control.layers(baseMaps, overlayMaps)`. Contoh skeleton:

```js
const map = L.map('map').setView([-3.732, 128.117], 14);

const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
const sat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');

const layers = {
  jalan: L.layerGroup(), sungai: L.layerGroup(), pantai: L.layerGroup(),
  batasNegeri: L.layerGroup(), batasDusun: L.layerGroup(),
  sekolah: L.layerGroup(), gereja: L.layerGroup(), masjid: L.layerGroup(),
  kantor: L.layerGroup(), puskesmas: L.layerGroup(), posyandu: L.layerGroup(),
  umkm: L.layerGroup(), wisata: L.layerGroup(), sarpras: L.layerGroup(),
};

// Isi tiap layer dari database (via PHP echo, sudah ada polanya di index.php).

L.control.layers(
  { 'OSM': osm, 'Satelit': sat },
  {
    'Jalan': layers.jalan, 'Sungai': layers.sungai, 'Pantai': layers.pantai,
    'Batas Negeri': layers.batasNegeri, 'Batas Dusun': layers.batasDusun,
    'Sekolah': layers.sekolah, 'Gereja': layers.gereja, 'Masjid': layers.masjid,
    'Kantor Negeri': layers.kantor, 'Puskesmas': layers.puskesmas,
    'Posyandu': layers.posyandu, 'UMKM': layers.umkm,
    'Tempat Wisata': layers.wisata, 'Sarana Prasarana': layers.sarpras
  },
  { collapsed: false }
).addTo(map);
```

Untuk garis (jalan/sungai/pantai/batas) simpan sebagai GeoJSON di DB
(kolom TEXT) atau file `assets/geojson/*.geojson`, lalu
`L.geoJSON(data).addTo(layers.jalan)`.

## 6) Data Penduduk — Filter + Export

**File:** `penduduk.php`

- Tambahkan form GET dengan field: `dusun`, `jk`, `umur_min`, `umur_max`,
  `pendidikan`, `pekerjaan`, `agama`. Bangun WHERE dinamis dengan
  parameter binding PDO.
- **Export Excel**: pakai library **PhpSpreadsheet** (`composer require phpoffice/phpspreadsheet`).
- **Export PDF**: pakai **Dompdf** (`composer require dompdf/dompdf`).
- **Print**: tombol yang memanggil `window.print()` + CSS `@media print`.

Buat file:
- `export/penduduk_excel.php`
- `export/penduduk_pdf.php`
- `export/penduduk_print.php`

Semua export **wajib** memvalidasi session admin (kecuali print) — jangan
buat endpoint publik yang membocorkan data pribadi.

## 7) Dashboard Admin

**File baru:** `admin/dashboard.php` (atau timpa `admin/index.php`).

Isi:
```php
// Query ringkas untuk kartu statistik
$stats = [
  'penduduk' => $pdo->query('SELECT COUNT(*) FROM penduduk')->fetchColumn(),
  'kk'       => $pdo->query('SELECT COUNT(DISTINCT no_kk) FROM penduduk')->fetchColumn(),
  'aparatur' => $pdo->query('SELECT COUNT(*) FROM aparatur')->fetchColumn(),
  'umkm'     => $pdo->query('SELECT COUNT(*) FROM umkm')->fetchColumn(),
  'wisata'   => $pdo->query('SELECT COUNT(*) FROM pariwisata')->fetchColumn(),
  'berita'   => $pdo->query('SELECT COUNT(*) FROM berita')->fetchColumn(),
  'agenda'   => $pdo->query('SELECT COUNT(*) FROM agenda')->fetchColumn(),
];
```

Tampilkan:
- **Card statistik**: 7 kartu dengan icon Lucide.
- **Donut chart** (Chart.js): komposisi penduduk per dusun / jenis kelamin.
- **Bar chart**: penduduk per kelompok umur, atau APBDes per tahun.
- **Aktivitas terbaru**: 10 baris terakhir dari tabel `audit_log` (poin 9).

## 8) Manajemen User (Role)

**Tabel baru (SQL):**

```sql
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100),
  role ENUM('super_admin','operator','editor') NOT NULL DEFAULT 'editor',
  is_active TINYINT(1) DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

Bila tabel admin lama sudah ada, jalankan `ALTER TABLE ... ADD role ENUM(...)`.

**Hak akses (contoh helper `admin/includes/acl.php`):**
```php
function require_role(array $allowed) {
    $r = $_SESSION['admin_role'] ?? null;
    if (!in_array($r, $allowed, true)) { http_response_code(403); exit('Akses ditolak'); }
}
```
- `super_admin`: semua
- `operator`: CRUD data (tanpa manajemen user & backup)
- `editor`: hanya berita, agenda, pengumuman, galeri

## 9) Audit Log

**Tabel baru:**
```sql
CREATE TABLE IF NOT EXISTS audit_log (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  username VARCHAR(50),
  action VARCHAR(50),        -- login, logout, create, update, delete
  entity VARCHAR(50),        -- penduduk, umkm, berita, ...
  entity_id VARCHAR(50),
  description TEXT,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id), INDEX (entity), INDEX (created_at)
);
```

Helper `admin/includes/audit.php`:
```php
function audit(PDO $pdo, string $action, string $entity, $id = null, string $desc = ''): void {
    $stmt = $pdo->prepare('INSERT INTO audit_log(user_id,username,action,entity,entity_id,description,ip_address,user_agent) VALUES(?,?,?,?,?,?,?,?)');
    $stmt->execute([
        $_SESSION['admin_id'] ?? null,
        $_SESSION['admin_user'] ?? null,
        $action, $entity, $id, $desc,
        $_SERVER['REMOTE_ADDR'] ?? '',
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
}
```
Panggil pada `login.php`, `logout.php`, dan setiap aksi CREATE/UPDATE/DELETE
di `admin/manage*.php`.

Tampilkan di `admin/audit_log.php` dengan filter tanggal/user/entity.

## 10) Backup & Restore Database

**File baru:** `admin/backup.php` (role `super_admin` saja).

- **Backup / Export SQL**: gunakan `mysqldump` via `shell_exec` bila
  tersedia (XAMPP menyediakan `mysqldump.exe` di `mysql/bin/`). Kirim
  hasilnya sebagai download `.sql`.
- **Restore**: form upload `.sql`, lalu jalankan `mysql -u ... < file.sql`
  atau parse per statement dan `PDO::exec()`.

**PERINGATAN KEAMANAN**: pastikan halaman ini benar-benar hanya bisa
diakses `super_admin`, dan sanitasi nama file yang dikembalikan.

## 11) Statistik Pengunjung

**Tabel:**
```sql
CREATE TABLE IF NOT EXISTS visitor_log (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  browser VARCHAR(50),
  device VARCHAR(50),         -- desktop / mobile / tablet
  url VARCHAR(255),
  visited_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (visited_at)
);
```
Tambahkan `includes/tracker.php` yang di-include dari `includes/header.php`
untuk mencatat 1 baris per pageview publik (bukan admin). Parsing browser
& device sederhana bisa pakai regex `HTTP_USER_AGENT`.

Dashboard: agregasi `WHERE DATE(visited_at) = CURDATE()` untuk "hari ini",
`YEARWEEK`, `YEAR/MONTH` untuk minggu/bulan.

## 12) Keamanan — Checklist penerapan

- **Prepared statement**: audit setiap `->query("...$var...")` dan ubah ke
  `->prepare(...); ->execute([...])`.
- **Password hash**: pastikan `login.php` memakai `password_verify()` dan
  penambahan user memakai `password_hash($pw, PASSWORD_BCRYPT)`.
- **CSRF**: tambahkan `includes/csrf.php`:
  ```php
  function csrf_token(): string {
      if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
      return $_SESSION['csrf'];
  }
  function csrf_check(): void {
      if (($_POST['_csrf'] ?? '') !== ($_SESSION['csrf'] ?? '_')) {
          http_response_code(419); exit('Invalid CSRF token');
      }
  }
  ```
  Sisipkan `<input type="hidden" name="_csrf" value="<?= csrf_token() ?>">`
  di semua form admin dan panggil `csrf_check()` di awal handler POST.
- **Session timeout**: di `config/config.php` set
  `ini_set('session.gc_maxlifetime', 1800);` dan cek `$_SESSION['last_activity']`
  di `admin/includes/header.php` — logout otomatis jika idle > 30 menit.
- **Validasi upload**: whitelist MIME (`image/jpeg`, `image/png`,
  `image/webp`, `application/pdf`), whitelist ekstensi, batas ukuran
  (`$_FILES['x']['size'] < 5*1024*1024`), rename ke
  `uniqid('','').$ext` — jangan pakai nama asli.
- **`uploads/.htaccess`** (sudah ada di proyek): pastikan berisi
  `php_flag engine off` agar file yang diupload tidak dieksekusi.
- **Sanitasi output**: konsisten pakai helper `h()` yang sudah dipakai.

## 13) Responsive

- Header sudah pakai Tailwind CDN dengan breakpoint default.
- Audit tabel besar (`penduduk.php`, `keuangan.php`, `inventaris.php`)
  dengan `overflow-x-auto` + `min-w-[720px]`.
- WebGIS: `#map { height: 55vh }` di viewport < 768px agar tidak dominan.
- Test di Chrome DevTools device toolbar (iPhone SE, iPad, desktop 1440).

## 14) Optimasi

- **Struktur folder**: sudah cukup rapi. Pisahkan file export ke `export/`,
  dan API JSON ke `api/`.
- **CSS/JS**: pindah dari Tailwind CDN ke build lokal (`npx tailwindcss`)
  saat siap produksi. Untuk XAMPP dev tetap boleh CDN.
- **Query DB**: tambahkan index pada kolom yang sering di-WHERE
  (`penduduk.dusun`, `penduduk.jenis_kelamin`, `visitor_log.visited_at`).
- **Loading**: aktifkan gzip di Apache, cache header sudah ada di `.htaccess`.
- **SEO**: setiap halaman sudah punya `$page_title` — tambahkan
  `<meta name="description">` per halaman (di `includes/header.php`
  gunakan `$page_description` bila diset).
- **Hilangkan kode tak terpakai**: hapus `portal.php` bila memang tidak
  dipakai lagi (sudah dilepas dari DirectoryIndex). Grep sisa referensi
  sebelum menghapus.

## 15) Dokumentasi

File `README.md` di paket ini menggantikan README bawaan. Sudah bersih
dari credit template.

---

# Hal yang Tidak Berubah

Semua fitur berikut TIDAK disentuh patch ini — hanya navbar, footer,
routing login, dan README:

WebGIS, Profil, Pemerintahan, Aparatur, Penduduk, Keuangan, UMKM, Potensi,
Pariwisata, Berita, Agenda, Galeri, Video, Dokumen, FAQ, Kontak, seluruh
CRUD, database, dan sistem login admin.

---

# Cara Penerapan Cepat

1. **Backup** proyek Anda lebih dulu.
2. Salin file berikut dari paket ini ke proyek Anda (timpa):
   - `includes/footer.php`
   - `.htaccess`
   - `README.md`
3. Buka `includes/navbar.php`, terapkan patch sesuai
   `includes/navbar.php.patch.txt` (2 blok pengganti).
4. Test:
   - Buka `http://localhost/webgis-negeri-latuhalat/` — tombol login
     sudah tidak ada di navbar, footer sudah hilang.
   - Buka `/admin` dan `/login` — keduanya membuka form login.
   - Login → tombol "Panel"/"Logout" muncul di navbar.
5. Lanjutkan poin 4–14 secara bertahap mengikuti cetak biru di atas.
