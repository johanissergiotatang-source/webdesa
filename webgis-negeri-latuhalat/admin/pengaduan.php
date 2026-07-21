<?php
/**
 * ADMIN — Kelola Pengaduan Masyarakat (Lengkap).
 * Fitur: filter (tanggal/kategori/status), search (tiket/nama), peta lokasi,
 * grafik per bulan, cetak PDF.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_admin();

$page_title = "Admin • Pengaduan";
$err = null; $ok = null;

/* ============================ AKSI POST ============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { $err = 'CSRF gagal.'; }
    else {
        $id = (int)($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';
        if ($action === 'update_status') {
            $status = $_POST['status'] ?? '';
            if (in_array($status, ['Menunggu Verifikasi','Diproses','Dalam Penanganan','Selesai','Ditolak'], true)) {
                $pdo->prepare("UPDATE pengaduan SET status=? WHERE id=?")->execute([$status,$id]);
                if (function_exists('audit_log')) audit_log($pdo, 'update_status', 'pengaduan', $id, "→ $status");
                $ok = "Status diperbarui.";
            }
        } elseif ($action === 'add_komentar') {
            $kom = sanitize_text($_POST['komentar'] ?? '', 3000);
            $foto_rel = null;
            try {
                $up = handle_upload('foto','pengaduan_admin', ['image/jpeg','image/png','image/webp'], ['jpg','jpeg','png','webp']);
                if ($up) $foto_rel = $up['rel'];
            } catch (Throwable $e) { $err = "Foto: ".$e->getMessage(); }
            if ($kom && !$err) {
                $pdo->prepare("INSERT INTO pengaduan_komentar (pengaduan_id,komentar,foto,oleh,role) VALUES (?,?,?,?,?)")
                    ->execute([$id,$kom,$foto_rel,$_SESSION['admin_name'] ?? $_SESSION['admin_user'] ?? 'Admin',$_SESSION['admin_role'] ?? '']);
                if (function_exists('audit_log')) audit_log($pdo, 'add_komentar', 'pengaduan', $id);
                $ok = "Komentar dikirim.";
            }
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM pengaduan WHERE id=?")->execute([$id]);
            if (function_exists('audit_log')) audit_log($pdo, 'delete', 'pengaduan', $id);
            $ok = "Pengaduan dihapus.";
        }
    }
}

/* ============================ FILTER & SEARCH ============================ */
$f_status   = trim($_GET['status'] ?? '');
$f_kategori = trim($_GET['kategori'] ?? '');
$f_dari     = trim($_GET['dari'] ?? '');
$f_sampai   = trim($_GET['sampai'] ?? '');
$q          = trim($_GET['q'] ?? '');

$where = []; $params = [];
if ($f_status)   { $where[] = "status = ?";     $params[] = $f_status; }
if ($f_kategori) { $where[] = "kategori = ?";   $params[] = $f_kategori; }
if ($f_dari && preg_match('/^\d{4}-\d{2}-\d{2}$/',$f_dari))   { $where[] = "DATE(created_at) >= ?"; $params[] = $f_dari; }
if ($f_sampai && preg_match('/^\d{4}-\d{2}-\d{2}$/',$f_sampai)){ $where[] = "DATE(created_at) <= ?"; $params[] = $f_sampai; }
if ($q !== '')   { $where[] = "(tiket LIKE ? OR nama LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
$sqlWhere = $where ? ('WHERE '.implode(' AND ', $where)) : '';

$stmt = $pdo->prepare("SELECT * FROM pengaduan $sqlWhere ORDER BY created_at DESC LIMIT 500");
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Data untuk peta (yang punya koordinat, ikuti filter)
$rows_map = array_values(array_filter($rows, fn($r)=> !empty($r['latitude']) && !empty($r['longitude'])));

// Grafik per bulan (12 bulan terakhir, ikuti filter kategori/status jika ada)
$chartWhere = ["created_at >= (NOW() - INTERVAL 12 MONTH)"];
$chartParams = [];
if ($f_status)   { $chartWhere[] = "status=?";   $chartParams[] = $f_status; }
if ($f_kategori) { $chartWhere[] = "kategori=?"; $chartParams[] = $f_kategori; }
$sqlChart = "SELECT DATE_FORMAT(created_at,'%Y-%m') m, COUNT(*) c FROM pengaduan WHERE ".implode(' AND ',$chartWhere)." GROUP BY m ORDER BY m";
$chartStmt = $pdo->prepare($sqlChart);
$chartStmt->execute($chartParams);
$grafik_bulan = $chartStmt->fetchAll();

// Query string untuk link cetak PDF (bawa semua filter)
$qs_pdf = http_build_query(array_filter([
    'status'=>$f_status,'kategori'=>$f_kategori,'dari'=>$f_dari,'sampai'=>$f_sampai,'q'=>$q,
]));

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/includes/sidebar.php';
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <h1 class="font-display text-2xl font-extrabold text-brand-dark">Kelola Pengaduan</h1>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo BASE_URL; ?>admin/pengaduan_pdf.php?<?php echo $qs_pdf; ?>" target="_blank"
               class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-3 py-2 rounded-lg shadow">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak PDF
            </a>
            <a href="<?php echo BASE_URL; ?>admin/pengaduan.php"
               class="inline-flex items-center gap-1.5 bg-white border border-slate-200 text-slate-600 text-xs font-bold px-3 py-2 rounded-lg hover:border-brand-blue">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset Filter
            </a>
        </div>
    </div>

    <?php if ($ok):  ?><div class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg px-3 py-2"><?php echo h($ok); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="text-xs bg-rose-50 text-rose-700 border border-rose-200 rounded-lg px-3 py-2"><?php echo h($err); ?></div><?php endif; ?>

    <!-- FILTER PANEL -->
    <form method="get" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 grid md:grid-cols-6 gap-3 text-xs">
        <div class="md:col-span-2">
            <label class="block font-bold text-slate-600 mb-1">Cari (Nomor Tiket / Nama)</label>
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-2.5 top-2.5 text-slate-400"></i>
                <input name="q" value="<?php echo h($q); ?>" placeholder="PGD-2026… atau nama pelapor"
                       class="w-full border border-slate-200 rounded-lg pl-8 pr-3 py-2">
            </div>
        </div>
        <div>
            <label class="block font-bold text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full border border-slate-200 rounded-lg px-2 py-2 bg-white">
                <option value="">Semua</option>
                <?php foreach (['Menunggu Verifikasi','Diproses','Dalam Penanganan','Selesai','Ditolak'] as $s): ?>
                    <option <?php echo $f_status===$s?'selected':''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block font-bold text-slate-600 mb-1">Kategori</label>
            <select name="kategori" class="w-full border border-slate-200 rounded-lg px-2 py-2 bg-white">
                <option value="">Semua</option>
                <?php foreach (['Infrastruktur','Kebersihan','Keamanan','Pelayanan','Sosial','Lainnya'] as $k): ?>
                    <option <?php echo $f_kategori===$k?'selected':''; ?>><?php echo $k; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block font-bold text-slate-600 mb-1">Dari</label>
            <input type="date" name="dari" value="<?php echo h($f_dari); ?>" class="w-full border border-slate-200 rounded-lg px-2 py-2">
        </div>
        <div>
            <label class="block font-bold text-slate-600 mb-1">Sampai</label>
            <input type="date" name="sampai" value="<?php echo h($f_sampai); ?>" class="w-full border border-slate-200 rounded-lg px-2 py-2">
        </div>
        <div class="md:col-span-6 flex justify-end">
            <button class="bg-brand-dark text-white font-bold px-4 py-2 rounded-lg">Terapkan Filter</button>
        </div>
    </form>

    <!-- INFO HASIL -->
    <p class="text-xs text-slate-500">Menampilkan <strong><?php echo count($rows); ?></strong> pengaduan.</p>

    <!-- GRAFIK & PETA -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm mb-2">Grafik Jumlah Pengaduan per Bulan</h3>
            <canvas id="cBulan" height="140"></canvas>
        </div>
        <div class="bg-white p-3 rounded-2xl border border-slate-100 shadow">
            <div class="flex items-center justify-between px-2 pt-1 pb-2">
                <h3 class="font-bold text-slate-700 text-sm">Peta Lokasi Pengaduan (<?php echo count($rows_map); ?>)</h3>
                <span class="text-[10px] text-slate-400">Hanya pengaduan dengan koordinat</span>
            </div>
            <div id="mapPeng" style="height:280px" class="rounded-xl overflow-hidden bg-slate-100"></div>
        </div>
    </div>

    <!-- LIST PENGADUAN -->
    <div class="space-y-4">
        <?php foreach ($rows as $r): ?>
            <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-5">
                <div class="flex justify-between items-start gap-4 flex-wrap">
                    <div class="min-w-0">
                        <p class="text-[11px] uppercase font-bold text-slate-400 tracking-widest">
                            <?php echo h($r['kategori']); ?> • <?php echo date('d M Y H:i', strtotime($r['created_at'])); ?>
                        </p>
                        <h3 class="font-bold text-slate-800 text-base mt-0.5"><?php echo h($r['judul']); ?></h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Tiket <span class="font-mono font-bold text-brand-dark"><?php echo h($r['tiket']); ?></span>
                            • Oleh <strong><?php echo h($r['nama']); ?></strong>
                            • HP <a href="https://wa.me/<?php echo preg_replace('/\D/','', $r['no_hp']); ?>" target="_blank" class="text-emerald-600 hover:underline"><?php echo h($r['no_hp']); ?></a>
                            <?php if ($r['lokasi']): ?>• 📍 <?php echo h($r['lokasi']); ?><?php endif; ?>
                        </p>
                    </div>
                    <form method="post" class="flex items-center gap-2 shrink-0">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                        <select name="status" class="text-xs border rounded-lg px-2 py-1 bg-white">
                            <?php foreach (['Menunggu Verifikasi','Diproses','Dalam Penanganan','Selesai','Ditolak'] as $s): ?>
                                <option <?php echo $r['status']===$s?'selected':''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="bg-brand-blue text-white text-xs font-bold px-3 py-1 rounded-lg">Simpan</button>
                    </form>
                </div>
                <p class="mt-2 text-sm text-slate-700 whitespace-pre-line"><?php echo h($r['isi']); ?></p>
                <?php if ($r['foto']): ?><img src="<?php echo UPLOAD_URL . h($r['foto']); ?>" class="mt-3 rounded-lg max-h-60"><?php endif; ?>

                <div class="mt-3 flex gap-3 flex-wrap text-[11px]">
                    <?php if ($r['latitude'] && $r['longitude']): ?>
                        <a target="_blank" href="https://www.google.com/maps?q=<?php echo $r['latitude']; ?>,<?php echo $r['longitude']; ?>"
                           class="text-brand-blue font-bold hover:underline">🗺️ Buka di Google Maps</a>
                    <?php endif; ?>
                    <form method="post" onsubmit="return confirm('Hapus pengaduan ini?')" class="inline">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                        <button class="text-rose-600 font-bold hover:underline">🗑️ Hapus</button>
                    </form>
                </div>

                <form method="post" enctype="multipart/form-data" class="mt-4 border-t pt-3 flex flex-col sm:flex-row gap-2">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="add_komentar">
                    <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                    <input name="komentar" required maxlength="3000" placeholder="Tulis tanggapan admin…" class="flex-1 border rounded-lg px-3 py-2 text-sm">
                    <input type="file" name="foto" accept="image/*" class="text-xs">
                    <button class="bg-brand-dark text-white text-xs font-bold px-4 py-2 rounded-lg">Kirim</button>
                </form>
            </div>
        <?php endforeach; ?>
        <?php if (!$rows): ?><div class="text-center text-slate-400 py-16 bg-white rounded-2xl border border-dashed">Tidak ada pengaduan cocok dengan filter.</div><?php endif; ?>
    </div>
</section>

<script>
// Grafik per bulan
const _bulan = <?php echo json_encode($grafik_bulan); ?>;
new Chart(document.getElementById('cBulan'), {
    type: 'line',
    data: {
        labels: _bulan.map(r=>r.m),
        datasets: [{label:'Jumlah Pengaduan', data:_bulan.map(r=>Number(r.c)), borderColor:'#7c3aed', backgroundColor:'#7c3aed33', tension:.35, fill:true}]
    },
    options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, ticks:{precision:0}}}}
});

// Peta lokasi pengaduan
const _mapData = <?php echo json_encode(array_map(fn($r)=>[
    'lat'=>(float)$r['latitude'], 'lng'=>(float)$r['longitude'],
    'tiket'=>$r['tiket'], 'judul'=>$r['judul'], 'nama'=>$r['nama'],
    'kategori'=>$r['kategori'], 'status'=>$r['status'],
    'foto'=> $r['foto'] ? UPLOAD_URL . $r['foto'] : null
], $rows_map)); ?>;

const map = L.map('mapPeng').setView([-3.7500, 128.1200], 13); // Latuhalat approx
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'© OpenStreetMap', maxZoom: 19
}).addTo(map);

const colorFor = s => ({
    'Menunggu Verifikasi':'#f59e0b','Diproses':'#0ea5e9','Dalam Penanganan':'#7c3aed',
    'Selesai':'#10b981','Ditolak':'#ef4444'
}[s] || '#64748b');

const bounds = [];
_mapData.forEach(p=>{
    const m = L.circleMarker([p.lat,p.lng], {
        radius:8, color:colorFor(p.status), fillColor:colorFor(p.status), fillOpacity:.8, weight:2
    }).addTo(map);
    const foto = p.foto ? `<img src="${p.foto}" style="max-width:180px;margin-top:4px;border-radius:6px">` : '';
    m.bindPopup(`
        <div style="font-family:sans-serif;font-size:12px;max-width:200px">
            <div style="font-weight:800">${p.judul}</div>
            <div style="color:#666;margin:2px 0">${p.kategori} • ${p.status}</div>
            <div>Tiket: <b>${p.tiket}</b></div>
            <div>Oleh: ${p.nama}</div>
            ${foto}
        </div>`);
    bounds.push([p.lat,p.lng]);
});
if (bounds.length) map.fitBounds(bounds, {padding:[30,30], maxZoom:16});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
