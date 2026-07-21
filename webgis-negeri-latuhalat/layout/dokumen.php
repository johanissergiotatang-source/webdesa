<?php
require_once 'config/config.php';
require_once 'config/database.php';

/* ============================================================
 * HANDLER UNDUH — WAJIB sebelum ada output HTML apa pun.
 * Semua link tombol "Unduh" di halaman ini memakai ?unduh=<id>
 * agar bisa mengecek keberadaan file di server dan menampilkan
 * pesan ramah kalau file-nya tidak ada (bukan 404 Apache).
 * ============================================================ */
if (isset($_GET['unduh'])) {
    $id = (int) $_GET['unduh'];

    try {
        $stmt = $pdo->prepare(
            "SELECT judul, file FROM dokumen_pemerintahan
             WHERE id = ? AND (deleted_at IS NULL OR deleted_at = '')
             AND (is_public = 1 OR is_public IS NULL)"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
    } catch (PDOException $e) {
        $row = false;
    }

    if (!$row) {
        header('Location: dokumen.php?err=notfound');
        exit;
    }

    // Normalisasi path: buang prefiks "uploads/" bila DB menyimpannya
    $filename = ltrim(str_replace('\\', '/', $row['file']), '/');
    if (stripos($filename, 'uploads/') === 0) {
        $filename = substr($filename, 8);
    }

    $absPath = __DIR__ . '/uploads/' . $filename;

    if (!is_file($absPath)) {
        // File tercatat di DB tapi tidak ada di server
        header('Location: dokumen.php?err=missing&f=' . urlencode($filename));
        exit;
    }

    // Kirim file
    while (ob_get_level() > 0) { ob_end_clean(); }
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($absPath) . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($absPath));
    readfile($absPath);
    exit;
}

$page_title = "Dokumen Pemerintahan Negeri";
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil daftar dokumen
try {
    $stmt = $pdo->query(
        "SELECT * FROM dokumen_pemerintahan
         WHERE (deleted_at IS NULL OR deleted_at = '')
         AND (is_public = 1 OR is_public IS NULL)
         ORDER BY id DESC"
    );
    $documents = $stmt->fetchAll();
} catch (PDOException $e) {
    $documents = [];
}

// Kelompokkan per kategori
$grouped = [];
foreach ($documents as $doc) {
    $kat = $doc['kategori'] ?? 'Lain-lain';
    $grouped[$kat][] = $doc;
}
?>

<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display">Dokumen Pemerintahan</h1>
        <p class="text-sm text-slate-300 mt-3 max-w-2xl">Arsip resmi Negeri Latuhalat: Keputusan Raja, Peraturan Negeri, dan dokumen lainnya.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <?php if (isset($_GET['err'])): ?>
        <div class="mb-8 rounded-2xl border border-rose-200 bg-rose-50 text-rose-800 px-5 py-4 text-sm">
            <?php if ($_GET['err'] === 'notfound'): ?>
                Dokumen tidak ditemukan atau sudah dihapus.
            <?php elseif ($_GET['err'] === 'missing'): ?>
                File <strong><?php echo h($_GET['f'] ?? ''); ?></strong> belum tersedia di server.
                Silakan hubungi admin untuk mengunggah ulang berkasnya.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($grouped)): ?>
        <div class="text-center py-16 text-slate-400 italic">Belum ada dokumen dipublikasikan.</div>
    <?php else: ?>
        <?php foreach ($grouped as $kategori => $items): ?>
            <section class="mb-12">
                <h2 class="text-lg font-extrabold text-brand-dark mb-4 font-display"><?php echo h($kategori); ?></h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($items as $doc): ?>
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="w-10 h-10 rounded-xl bg-brand-gold/15 flex items-center justify-center shrink-0">
                                    <i data-lucide="file-text" class="w-5 h-5 text-brand-orange"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800 leading-snug"><?php echo h($doc['judul'] ?? '-'); ?></h3>
                                    <?php if (!empty($doc['nomor'])): ?>
                                        <p class="text-[11px] text-slate-500 mt-0.5">No. <?php echo h($doc['nomor']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($doc['keterangan'])): ?>
                                <p class="text-xs text-slate-500 mb-4 leading-relaxed"><?php echo h($doc['keterangan']); ?></p>
                            <?php endif; ?>
                            <a href="dokumen.php?unduh=<?php echo (int)$doc['id']; ?>"
                               class="mt-auto inline-flex items-center justify-center gap-2 bg-brand-dark hover:bg-brand-medium text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                                <i data-lucide="download" class="w-4 h-4"></i> Unduh
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/section_dokumen_v3.php'; ?>
<?php include 'includes/footer.php'; ?>
