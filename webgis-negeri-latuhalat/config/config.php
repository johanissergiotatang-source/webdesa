<?php
// Konfigurasi Umum dan Auto-Detect Path Aplikasi
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Session timeout 60 menit
define('SESSION_TIMEOUT', 3600);
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();

// Auto-detect base path untuk XAMPP
$script_name = $_SERVER['SCRIPT_NAME'] ?? '/';
$base_dir = str_replace('\\', '/', dirname($script_name));
if (substr($base_dir, -1) !== '/') $base_dir .= '/';

$current_folder = basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? ''));
if (in_array($current_folder, ['admin','api','includes','config'])) {
    $base_url = str_replace($current_folder . '/', '', $base_dir);
} else {
    $base_url = $base_dir;
}
if (substr($base_url, 0, 1) !== '/') $base_url = '/' . $base_url;

define('BASE_URL', $base_url);
define('APP_NAME', 'WebGIS Negeri Latuhalat');
define('VILLAGE_NAME', 'Negeri Latuhalat');
define('VILLAGE_REGION', 'Kec. Nusaniwe, Kota Ambon, Maluku');
define('UPLOAD_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads');
define('UPLOAD_URL', BASE_URL . 'uploads/');
define('MAX_UPLOAD_BYTES', 10 * 1024 * 1024); // 10 MB

// ===== Notifikasi Pengaduan (ubah sesuai kebutuhan) =====
// Kosongkan string agar dinonaktifkan.
define('ADMIN_EMAIL', 'admin@latuhalat.desa.id'); // email admin penerima notifikasi
define('MAIL_FROM',   'no-reply@latuhalat.desa.id');
define('ADMIN_WA',    '6281234567890');           // nomor WA admin (format internasional, tanpa +)

// Helper XSS-safe output
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

// CSRF token helper
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="_csrf" value="'.h(csrf_token()).'">';
}
function csrf_verify() {
    $tok = $_POST['_csrf'] ?? '';
    return !empty($tok) && hash_equals($_SESSION['csrf_token'] ?? '', $tok);
}

// Upload handler aman
function handle_upload($field, $subdir, $allowedMime = null, $allowedExt = null) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new Exception("Upload gagal (kode {$f['error']}).");
    if ($f['size'] > MAX_UPLOAD_BYTES) throw new Exception("File melebihi 10 MB.");
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowedExt = $allowedExt ?: ['jpg','jpeg','png','webp','pdf','doc','docx','xls','xlsx','zip','rar'];
    if (!in_array($ext, $allowedExt, true)) throw new Exception("Ekstensi .$ext tidak diizinkan.");
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($f['tmp_name']);
    $allowedMime = $allowedMime ?: [
        'image/jpeg','image/png','image/webp','application/pdf',
        'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/zip','application/x-rar-compressed','application/x-rar','application/octet-stream'
    ];
    if (!in_array($mime, $allowedMime, true)) throw new Exception("Tipe file ($mime) tidak diizinkan.");
    $safeName = preg_replace('/[^a-z0-9\-]+/i','-', pathinfo($f['name'], PATHINFO_FILENAME));
    $finalName = date('Ymd_His') . '_' . substr($safeName,0,40) . '.' . $ext;
    $destDir = UPLOAD_DIR . DIRECTORY_SEPARATOR . $subdir;
    if (!is_dir($destDir)) @mkdir($destDir, 0777, true);
    $dest = $destDir . DIRECTORY_SEPARATOR . $finalName;
    if (!move_uploaded_file($f['tmp_name'], $dest)) throw new Exception("Gagal menyimpan file.");
    return ['name'=>$finalName,'mime'=>$mime,'size'=>$f['size'],'rel'=>"$subdir/$finalName"];
}

// Audit logger
function audit_log(PDO $pdo, $action, $entity=null, $entity_id=null, $desc=null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs
            (user_id, username, role, action, entity, entity_id, description, ip_address, user_agent)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $_SESSION['admin_id']   ?? null,
            $_SESSION['admin_user'] ?? null,
            $_SESSION['admin_role'] ?? null,
            $action, $entity, $entity_id, $desc,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '',0,255)
        ]);
    } catch (Throwable $e) { /* tabel belum ada saat pertama migrasi - abaikan */ }
}

// Role guard
function require_admin() {
    if (empty($_SESSION['admin_user'])) {
        header('Location: ' . BASE_URL . 'login.php'); exit;
    }
}
function require_role(array $roles) {
    require_admin();
    if (!in_array($_SESSION['admin_role'] ?? '', $roles, true)) {
        http_response_code(403);
        die('<h2 style="font-family:sans-serif;padding:40px">403 - Anda tidak memiliki akses ke halaman ini.</h2>');
    }
}

// Sanitasi teks input: trim, hapus karakter kontrol, potong panjang
if (!function_exists('sanitize_text')) {
function sanitize_text($value, $maxLen = 255) {
    $v = is_scalar($value) ? (string)$value : '';
    $v = trim($v);
    // hapus karakter kontrol kecuali tab/newline
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    if (function_exists('mb_substr')) {
        $v = mb_substr($v, 0, (int)$maxLen, 'UTF-8');
    } else {
        $v = substr($v, 0, (int)$maxLen);
    }
    return $v;
}

}

// Generate nomor tiket unik untuk pengaduan (mis. PGD-20260720-XXXXXX)
if (!function_exists('generate_tiket')) {
function generate_tiket($prefix = 'PGD') {
    $rand = strtoupper(bin2hex(random_bytes(3))); // 6 hex chars
    return sprintf('%s-%s-%s', $prefix, date('Ymd'), $rand);
}
}

// IP klien (fallback bila includes/functions.php belum dimuat)
if (!function_exists('client_ip')) {
    function client_ip(): string {
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($parts[0]);
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
