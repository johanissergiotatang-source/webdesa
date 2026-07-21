<?php
/**
 * Helper functions tambahan (v3).
 * Di-include otomatis oleh header.php.
 */

/** Ambil setting dari tabel pengaturan (dengan fallback). */
function get_setting(PDO $pdo, string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach ($pdo->query("SELECT k,v FROM pengaturan") as $row) {
                $cache[$row['k']] = $row['v'];
            }
        } catch (Throwable $e) { /* tabel belum ada */ }
    }
    return $cache[$key] ?? $default;
}

/** Generate nomor tiket pengaduan: PGD-YYYYMMDD-XXXX */
if (!function_exists('generate_tiket')) {
function generate_tiket(): string {
    return 'PGD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}
}

/** Sanitize teks bebas (buang tag, batasi panjang). */
if (!function_exists('sanitize_text')) {
function sanitize_text($str, int $max = 5000): string {
    $s = trim((string)$str);
    $s = strip_tags($s);
    if (function_exists('mb_substr')) return mb_substr($s, 0, $max);
    return substr($s, 0, $max);
}
}

/** Rate limit login sederhana berbasis tabel. */
function login_rate_limited(PDO $pdo, string $ip, int $window_min = 15, int $max_fail = 5): bool {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts
            WHERE ip_address=? AND success=0
              AND created_at >= (NOW() - INTERVAL ? MINUTE)");
        $stmt->execute([$ip, $window_min]);
        return (int)$stmt->fetchColumn() >= $max_fail;
    } catch (Throwable $e) { return false; }
}
function log_login_attempt(PDO $pdo, string $ip, ?string $user, bool $success): void {
    try {
        $stmt = $pdo->prepare("INSERT INTO login_attempts (ip_address,username,success) VALUES (?,?,?)");
        $stmt->execute([$ip, $user, $success ? 1 : 0]);
    } catch (Throwable $e) {}
}

/** IP klien (mendukung proxy). */
if (!function_exists('client_ip')) {
function client_ip(): string {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
}

/** Kirim security headers ringan. */
function send_security_headers(): void {
    if (headers_sent()) return;
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), microphone=(), camera=()');
}
send_security_headers();
