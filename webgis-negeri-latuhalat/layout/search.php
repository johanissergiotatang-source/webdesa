<?php
/**
 * SEARCH GLOBAL — mencari di berita, agenda, dokumen, wisata, umkm, pengaduan (judul saja).
 */
$page_title = "Hasil Pencarian";
require_once 'config/config.php';
require_once 'config/database.php';

$q = trim($_GET['q'] ?? '');
$q = mb_substr($q, 0, 80);
$results = [];
if ($q !== '' && strlen($q) >= 2) {
    $like = '%' . $q . '%';
    $queries = [
        ['berita',    "SELECT id, judul AS title, LEFT(isi,180) AS snippet, tanggal AS meta, 'Berita' AS badge, CONCAT('berita.php#',id) AS url FROM berita WHERE judul LIKE ? OR isi LIKE ? ORDER BY tanggal DESC LIMIT 10"],
        ['agenda',    "SELECT id, judul AS title, LEFT(deskripsi,180) AS snippet, tanggal AS meta, 'Agenda' AS badge, CONCAT('agenda.php#',id) AS url FROM agenda WHERE judul LIKE ? OR deskripsi LIKE ? ORDER BY tanggal DESC LIMIT 10"],
        ['dokumen',   "SELECT id, judul AS title, LEFT(COALESCE(deskripsi,''),180) AS snippet, created_at AS meta, 'Dokumen' AS badge, CONCAT('dokumen.php#',id) AS url FROM dokumen_pemerintahan WHERE judul LIKE ? OR COALESCE(deskripsi,'') LIKE ? ORDER BY created_at DESC LIMIT 10"],
        ['wisata',    "SELECT id, nama AS title, LEFT(deskripsi,180) AS snippet, kategori AS meta, 'Wisata' AS badge, CONCAT('pariwisata.php#',id) AS url FROM wisata WHERE nama LIKE ? OR deskripsi LIKE ? LIMIT 10"],
        ['umkm',      "SELECT id, nama_usaha AS title, LEFT(deskripsi,180) AS snippet, jenis_usaha AS meta, 'UMKM' AS badge, CONCAT('umkm.php#',id) AS url FROM umkm WHERE nama_usaha LIKE ? OR deskripsi LIKE ? LIMIT 10"],
        ['pengaduan', "SELECT id, judul AS title, LEFT(isi,180) AS snippet, created_at AS meta, 'Pengaduan' AS badge, 'cek_pengaduan.php' AS url FROM pengaduan WHERE judul LIKE ? LIMIT 10"],
    ];
    foreach ($queries as [$name, $sql]) {
        try {
            $st = $pdo->prepare($sql);
            $st->execute([$like, $like]);
            foreach ($st->fetchAll() as $r) $results[] = $r;
        } catch (Throwable $e) { /* tabel mungkin belum ada */ }
    }
}
include 'includes/header.php';
include 'includes/navbar.php';
?>
<section class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="font-display text-2xl font-extrabold text-brand-dark">Pencarian Global</h1>
    <form class="mt-4 flex gap-2" method="get">
        <input name="q" required maxlength="80" value="<?php echo h($q); ?>"
               class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm"
               placeholder="Ketik minimal 2 karakter…">
        <button class="bg-brand-dark text-white font-bold px-6 rounded-xl text-sm">Cari</button>
    </form>

    <?php if ($q !== ''): ?>
        <p class="text-xs text-slate-500 mt-3">Ditemukan <b><?php echo count($results); ?></b> hasil untuk "<?php echo h($q); ?>"</p>
        <div class="mt-4 space-y-3">
            <?php foreach ($results as $r): ?>
                <a href="<?php echo BASE_URL . h($r['url']); ?>" class="block bg-white rounded-xl border border-slate-100 p-4 hover:shadow hover:border-brand-blue/40">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-brand-blue/10 text-brand-blue"><?php echo h($r['badge']); ?></span>
                        <span class="text-[11px] text-slate-400"><?php echo h($r['meta']); ?></span>
                    </div>
                    <h3 class="font-bold text-slate-800 mt-1"><?php echo h($r['title']); ?></h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?php echo h($r['snippet']); ?></p>
                </a>
            <?php endforeach; ?>
            <?php if (!$results): ?>
                <div class="text-center text-slate-400 py-12">Tidak ada hasil. Coba kata kunci lain.</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
