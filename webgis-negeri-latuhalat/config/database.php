<?php
// Konfigurasi Database (XAMPP-compatible + auto-fallback socket→TCP)
if (!defined('DB_HOST')) {
    // Coba baca .env sederhana bila ada
    $envFile = dirname(__DIR__) . '/.env';
    $env = [];
    if (is_readable($envFile)) {
        foreach (file($envFile, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $l) {
            if (preg_match('/^\s*#/', $l)) continue;
            if (preg_match('/^\s*([A-Z_][A-Z0-9_]*)\s*=\s*"?(.*?)"?\s*$/i', $l, $m)) $env[$m[1]] = $m[2];
        }
    }
    define('DB_HOST', $env['DB_HOST']    ?? 'localhost');
    define('DB_USER', $env['DB_USER']    ?? 'root');
    define('DB_PASS', $env['DB_PASSWORD']?? ($env['DB_PASS'] ?? ''));
    define('DB_NAME', $env['DB_NAME']    ?? 'negeri_latuhalat_webgis');
    define('DB_PORT', (int)($env['DB_PORT'] ?? 3306));
}

function __wg_connect($host) {
    return new PDO(
        "mysql:host=$host;port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
}

try {
    try {
        $pdo = __wg_connect(DB_HOST);
    } catch (PDOException $e) {
        // Fallback: XAMPP di Linux sering perlu 127.0.0.1 (bukan socket)
        if (in_array(DB_HOST, ['localhost'], true) && strpos($e->getMessage(), 'No such file or directory') !== false) {
            $pdo = __wg_connect('127.0.0.1');
        } else {
            throw $e;
        }
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo "<div style='padding:24px;font-family:system-ui,sans-serif;background:#fff5f5;border:1px solid #feb2b2;border-radius:12px;max-width:640px;margin:60px auto;'>";
    echo "<h2 style='color:#c53030;margin-top:0;'>Koneksi Database Gagal</h2>";
    echo "<p>Langkah perbaikan:</p><ol style='line-height:1.7'>";
    echo "<li>Jalankan <b>MySQL</b> di XAMPP Control Panel.</li>";
    echo "<li>Buat database <b>" . htmlspecialchars(DB_NAME) . "</b> di phpMyAdmin.</li>";
    echo "<li>Impor <b>negeri_latuhalat_webgis.sql</b> lalu <b>upgrade_negeri.sql</b>.</li>";
    echo "</ol><p style='font-size:12px;color:#718096'>" . htmlspecialchars($e->getMessage()) . "</p></div>";
    exit;
}
