<?php
/**
 * Pencatat kunjungan halaman (dedup per-session per-hari).
 * Diinclude di footer supaya tidak memperlambat first-byte.
 */
try {
    if (!empty($pdo) && $pdo instanceof PDO) {
        $sess = hash('sha256', ($_SESSION['visitor_seed'] ?? '') . session_id() . date('Y-m-d'));
        if (empty($_SESSION['visitor_seed'])) {
            $_SESSION['visitor_seed'] = bin2hex(random_bytes(8));
        }
        $stmt = $pdo->prepare("INSERT INTO pengunjung_log
            (ip_address,user_agent,halaman,referer,session_hash) VALUES (?,?,?,?,?)");
        $stmt->execute([
            client_ip(),
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            substr($_SERVER['REQUEST_URI'] ?? '', 0, 255),
            substr($_SERVER['HTTP_REFERER'] ?? '', 0, 255),
            $sess,
        ]);
    }
} catch (Throwable $e) { /* silent */ }
