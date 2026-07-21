<?php
/**
 * ENDPOINT: download dokumen dengan counter.
 * URL: dokumen_download.php?id=123
 */
require_once 'config/config.php';
require_once 'config/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); die('ID tidak valid.'); }

$stmt = $pdo->prepare("SELECT * FROM dokumen_pemerintahan WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$doc = $stmt->fetch();
if (!$doc) { http_response_code(404); die('Dokumen tidak ditemukan.'); }

$rel = $doc['file'] ?? $doc['file_path'] ?? '';
$abs = UPLOAD_DIR . DIRECTORY_SEPARATOR . 'dokumen' . DIRECTORY_SEPARATOR . basename($rel);
if (!is_file($abs)) {
    // fallback: mungkin sudah path relatif lengkap
    $alt = UPLOAD_DIR . DIRECTORY_SEPARATOR . ltrim($rel, '/\\');
    if (is_file($alt)) $abs = $alt;
}
if (!is_file($abs)) { http_response_code(404); die('File fisik tidak ditemukan.'); }

// Increment counter (best-effort)
try {
    $pdo->prepare("UPDATE dokumen_pemerintahan SET download_count = COALESCE(download_count,0) + 1 WHERE id=?")
        ->execute([$id]);
} catch (Throwable $e) {}

$fname = basename($abs);
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $fname . '"');
header('Content-Length: ' . filesize($abs));
header('Cache-Control: private, max-age=0, must-revalidate');
readfile($abs);
exit;
