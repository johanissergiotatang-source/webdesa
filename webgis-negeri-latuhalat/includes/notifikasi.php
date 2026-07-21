<?php
/**
 * Helper Notifikasi Pengaduan.
 * - Kirim email ke ADMIN_EMAIL (jika di-set di config).
 * - Catat notifikasi in-app ke tabel `notifikasi` (dibuat otomatis).
 * - Sediakan link WhatsApp siap-klik untuk admin.
 *
 * Semua kegagalan dibungkus try/catch agar tidak mengganggu proses simpan pengaduan.
 */

if (!function_exists('ensure_notifikasi_table')) {
    function ensure_notifikasi_table(PDO $pdo): void {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS notifikasi (
                id INT AUTO_INCREMENT PRIMARY KEY,
                jenis VARCHAR(40) NOT NULL,
                judul VARCHAR(200) NOT NULL,
                pesan TEXT NULL,
                link VARCHAR(255) NULL,
                dibaca TINYINT(1) NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX (dibaca), INDEX (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        } catch (Throwable $e) {}
    }
}

if (!function_exists('notify_new_pengaduan')) {
    function notify_new_pengaduan(PDO $pdo, array $data): void {
        ensure_notifikasi_table($pdo);
        $tiket    = $data['tiket']    ?? '-';
        $nama     = $data['nama']     ?? '-';
        $kategori = $data['kategori'] ?? '-';
        $judul    = $data['judul']    ?? '-';
        $no_hp    = $data['no_hp']    ?? '';

        // 1) Simpan notifikasi in-app
        try {
            $pdo->prepare("INSERT INTO notifikasi (jenis,judul,pesan,link) VALUES (?,?,?,?)")
                ->execute([
                    'pengaduan_baru',
                    "Pengaduan baru: $tiket",
                    "Dari: $nama • Kategori: $kategori • Judul: $judul",
                    'admin/pengaduan.php?q=' . urlencode($tiket),
                ]);
        } catch (Throwable $e) {}

        // 2) Email ke admin (jika ADMIN_EMAIL diset)
        if (defined('ADMIN_EMAIL') && filter_var(ADMIN_EMAIL, FILTER_VALIDATE_EMAIL)) {
            try {
                $to = ADMIN_EMAIL;
                $subject = "[Pengaduan Baru] $tiket - $judul";
                $body  = "Ada pengaduan baru masuk ke sistem Negeri Latuhalat.\n\n"
                       . "Nomor Tiket : $tiket\n"
                       . "Nama        : $nama\n"
                       . "No. HP      : $no_hp\n"
                       . "Kategori    : $kategori\n"
                       . "Judul       : $judul\n\n"
                       . "Isi:\n" . ($data['isi'] ?? '') . "\n\n"
                       . "Buka panel admin untuk menindaklanjuti.\n";
                $from = defined('MAIL_FROM') ? MAIL_FROM : ('no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
                $headers = "From: Sistem Negeri Latuhalat <$from>\r\n"
                         . "Reply-To: $from\r\n"
                         . "Content-Type: text/plain; charset=UTF-8\r\n";
                @mail($to, $subject, $body, $headers);
            } catch (Throwable $e) {}
        }

        // 3) Hook WhatsApp: simpan link siap-klik ke tabel notifikasi bila nomor admin diset
        if (defined('ADMIN_WA') && ADMIN_WA) {
            try {
                $waNum = preg_replace('/\D/', '', ADMIN_WA);
                $waMsg = "🔔 *Pengaduan Baru*\nTiket: $tiket\nDari: $nama\nKategori: $kategori\nJudul: $judul";
                $waLink = "https://wa.me/$waNum?text=" . rawurlencode($waMsg);
                $pdo->prepare("INSERT INTO notifikasi (jenis,judul,pesan,link) VALUES (?,?,?,?)")
                    ->execute(['whatsapp', "Teruskan ke WhatsApp Admin ($tiket)", $waMsg, $waLink]);
            } catch (Throwable $e) {}
        }
    }
}
