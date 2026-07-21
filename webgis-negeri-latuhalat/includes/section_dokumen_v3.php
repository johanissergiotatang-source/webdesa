<?php
/* Section tambahan: Dokumen v3 (kategori, search, download counter).
   Menampilkan grid dokumen dari tabel `dokumen_pemerintahan` dgn filter. */
try {
    $cats = $pdo->query("SELECT * FROM dokumen_kategori ORDER BY urutan,nama")->fetchAll();
} catch (Throwable $e) { $cats = []; }

$filter_cat = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;
$q_doc = trim($_GET['qdoc'] ?? '');
$q_doc = mb_substr($q_doc, 0, 80);

$sql = "SELECT d.*, dk.nama AS kategori_nama FROM dokumen_pemerintahan d
        LEFT JOIN dokumen_kategori dk ON dk.id = d.kategori_id WHERE 1=1";
$params = [];
if ($filter_cat) { $sql .= " AND d.kategori_id=?"; $params[] = $filter_cat; }
if ($q_doc !== '') { $sql .= " AND (d.judul LIKE ? OR COALESCE(d.deskripsi,'') LIKE ?)"; $params[] = "%$q_doc%"; $params[] = "%$q_doc%"; }
$sql .= " ORDER BY d.created_at DESC LIMIT 200";
try { $st = $pdo->prepare($sql); $st->execute($params); $docs_v3 = $st->fetchAll(); }
catch (Throwable $e) { $docs_v3 = []; }
?>
<section class="max-w-7xl mx-auto px-4 py-12" id="dokumen-v3">
    <div class="text-center mb-6">
        <h2 class="font-display text-2xl font-extrabold text-brand-dark">Arsip Dokumen Pemerintahan</h2>
        <p class="text-xs text-slate-500 mt-1">Filter berdasarkan kategori atau cari langsung dari judul.</p>
    </div>

    <form method="get" class="flex flex-col md:flex-row gap-2 items-center mb-5">
        <input type="text" name="qdoc" value="<?php echo h($q_doc); ?>" placeholder="Cari dokumen…" class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm">
        <select name="kat" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="0">Semua Kategori</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?php echo (int)$c['id']; ?>" <?php echo $filter_cat==(int)$c['id']?'selected':''; ?>><?php echo h($c['nama']); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="bg-brand-dark text-white font-bold text-xs px-5 py-2.5 rounded-xl">Filter</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($docs_v3 as $d): ?>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col">
                <div class="flex items-start gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-blue/10 text-brand-blue flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <?php if (!empty($d['kategori_nama'])): ?>
                            <span class="text-[10px] font-extrabold uppercase text-brand-gold"><?php echo h($d['kategori_nama']); ?></span>
                        <?php endif; ?>
                        <h3 class="text-sm font-bold text-slate-800 leading-snug"><?php echo h($d['judul']); ?></h3>
                    </div>
                </div>
                <?php if (!empty($d['deskripsi'])): ?>
                    <p class="text-xs text-slate-500 mb-3 line-clamp-3"><?php echo h($d['deskripsi']); ?></p>
                <?php endif; ?>
                <div class="mt-auto flex items-center justify-between">
                    <span class="text-[11px] text-slate-400 inline-flex items-center gap-1">
                        <i data-lucide="download-cloud" class="w-3 h-3"></i>
                        <?php echo (int)($d['download_count'] ?? 0); ?> unduhan
                    </span>
                    <a href="<?php echo BASE_URL; ?>dokumen_download.php?id=<?php echo (int)$d['id']; ?>"
                       class="bg-brand-dark hover:bg-brand-medium text-white text-xs font-bold px-4 py-2 rounded-xl inline-flex items-center gap-2">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$docs_v3): ?><div class="col-span-full text-center py-12 text-slate-400 italic">Belum ada dokumen sesuai filter.</div><?php endif; ?>
    </div>
</section>
