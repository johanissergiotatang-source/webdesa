<?php
/**
 * ADMIN — Dashboard Statistik.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_admin();
$page_title = "Admin • Dashboard";

function safe_count(PDO $pdo, string $sql, array $p = []): int {
    try { $s = $pdo->prepare($sql); $s->execute($p); return (int)$s->fetchColumn(); } catch (Throwable $e) { return 0; }
}
function safe_rows(PDO $pdo, string $sql): array {
    try { return $pdo->query($sql)->fetchAll(); } catch (Throwable $e) { return []; }
}

$stats = [
    'penduduk' => safe_count($pdo, "SELECT COUNT(*) FROM penduduk"),
    'berita'   => safe_count($pdo, "SELECT COUNT(*) FROM berita"),
    'agenda'   => safe_count($pdo, "SELECT COUNT(*) FROM agenda"),
    'dokumen'  => safe_count($pdo, "SELECT COUNT(*) FROM dokumen_pemerintahan"),
    'pengaduan'=> safe_count($pdo, "SELECT COUNT(*) FROM pengaduan"),
    'kunjungan_hari_ini' => safe_count($pdo, "SELECT COUNT(DISTINCT session_hash) FROM pengunjung_log WHERE DATE(created_at)=CURDATE()"),
];

// Pengaduan per status (untuk kartu ringkas)
$peng_status_map = [
    'Menunggu Verifikasi' => 0,
    'Diproses'            => 0,
    'Dalam Penanganan'    => 0,
    'Selesai'             => 0,
    'Ditolak'             => 0,
];
foreach (safe_rows($pdo, "SELECT status, COUNT(*) c FROM pengaduan GROUP BY status") as $r) {
    $peng_status_map[$r['status']] = (int)$r['c'];
}
$peng_menunggu = $peng_status_map['Menunggu Verifikasi'];
$peng_proses   = $peng_status_map['Diproses'] + $peng_status_map['Dalam Penanganan'];
$peng_selesai  = $peng_status_map['Selesai'];
$peng_tolak    = $peng_status_map['Ditolak'];

// Pengaduan baru 24 jam
$peng_baru_24 = safe_count($pdo, "SELECT COUNT(*) FROM pengaduan WHERE created_at >= (NOW() - INTERVAL 24 HOUR)");

// Grafik
$visitors = safe_rows($pdo, "SELECT DATE(created_at) d, COUNT(DISTINCT session_hash) c
    FROM pengunjung_log WHERE created_at >= (NOW() - INTERVAL 30 DAY) GROUP BY d ORDER BY d");
$berita_bulan = safe_rows($pdo, "SELECT DATE_FORMAT(tanggal,'%Y-%m') m, COUNT(*) c
    FROM berita WHERE tanggal >= (NOW() - INTERVAL 12 MONTH) GROUP BY m ORDER BY m");
$pengaduan_bulan = safe_rows($pdo, "SELECT DATE_FORMAT(created_at,'%Y-%m') m, COUNT(*) c
    FROM pengaduan WHERE created_at >= (NOW() - INTERVAL 12 MONTH) GROUP BY m ORDER BY m");
$pengaduan_status_chart = safe_rows($pdo, "SELECT status, COUNT(*) c FROM pengaduan GROUP BY status");
$dokumen_kat = safe_rows($pdo, "SELECT COALESCE(dk.nama,'Umum') AS k, COUNT(*) c
    FROM dokumen_pemerintahan d LEFT JOIN dokumen_kategori dk ON dk.id=d.kategori_id GROUP BY k");
$penduduk_jk = safe_rows($pdo, "SELECT jenis_kelamin j, COUNT(*) c FROM penduduk GROUP BY jenis_kelamin");

// Pengaduan terbaru (5)
$peng_terbaru = safe_rows($pdo, "SELECT id,tiket,nama,kategori,status,created_at FROM pengaduan ORDER BY created_at DESC LIMIT 5");

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/includes/sidebar.php';
?>
<section class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-start justify-between flex-wrap gap-3">
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand-dark">Dashboard Admin</h1>
            <p class="text-xs text-slate-500 mt-1">Ringkasan statistik dan pengaduan masyarakat.</p>
        </div>
        <?php if ($peng_baru_24 > 0): ?>
        <a href="<?php echo BASE_URL; ?>admin/pengaduan.php?status=Menunggu%20Verifikasi"
           class="inline-flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-4 py-2 rounded-xl hover:bg-rose-100">
           <i data-lucide="bell-ring" class="w-4 h-4"></i>
           <?php echo $peng_baru_24; ?> pengaduan baru dalam 24 jam
        </a>
        <?php endif; ?>
    </div>

    <!-- Ringkasan Pengaduan -->
    <div>
      <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Pengaduan Masyarakat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php foreach ([
            ['clock',        'Menunggu',  $peng_menunggu, 'text-amber-700 bg-amber-50 border-amber-200',  'Menunggu Verifikasi'],
            ['loader',       'Diproses',  $peng_proses,   'text-sky-700 bg-sky-50 border-sky-200',        'Diproses'],
            ['check-circle-2','Selesai',  $peng_selesai,  'text-emerald-700 bg-emerald-50 border-emerald-200','Selesai'],
            ['x-circle',     'Ditolak',   $peng_tolak,    'text-rose-700 bg-rose-50 border-rose-200',     'Ditolak'],
        ] as $c): ?>
          <a href="<?php echo BASE_URL; ?>admin/pengaduan.php?status=<?php echo urlencode($c[4]); ?>"
             class="block rounded-2xl p-4 border shadow-sm hover:shadow-md transition <?php echo $c[3]; ?>">
            <div class="flex items-center gap-2">
              <i data-lucide="<?php echo $c[0]; ?>" class="w-4 h-4"></i>
              <p class="text-[11px] uppercase font-bold tracking-widest"><?php echo $c[1]; ?></p>
            </div>
            <p class="mt-2 text-3xl font-extrabold"><?php echo number_format($c[2]); ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Kartu Statistik Umum -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <?php foreach ([
            ['users','Penduduk',$stats['penduduk'],'text-blue-600 bg-blue-50'],
            ['newspaper','Berita',$stats['berita'],'text-emerald-600 bg-emerald-50'],
            ['calendar','Agenda',$stats['agenda'],'text-amber-600 bg-amber-50'],
            ['file-text','Dokumen',$stats['dokumen'],'text-rose-600 bg-rose-50'],
            ['megaphone','Total Pengaduan',$stats['pengaduan'],'text-purple-600 bg-purple-50'],
            ['eye','Kunjungan Hari Ini',$stats['kunjungan_hari_ini'],'text-cyan-600 bg-cyan-50'],
        ] as $c): ?>
            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
                <div class="w-9 h-9 rounded-xl <?php echo $c[3]; ?> flex items-center justify-center">
                    <i data-lucide="<?php echo $c[0]; ?>" class="w-4 h-4"></i>
                </div>
                <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold mt-3"><?php echo $c[1]; ?></p>
                <p class="text-2xl font-extrabold text-slate-800"><?php echo number_format((int)$c[2]); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pengaduan Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow p-5">
      <div class="flex items-center justify-between">
        <h3 class="font-bold text-slate-700 text-sm">Pengaduan Terbaru</h3>
        <a href="<?php echo BASE_URL; ?>admin/pengaduan.php" class="text-xs font-bold text-brand-blue hover:underline">Lihat semua →</a>
      </div>
      <div class="overflow-x-auto mt-3">
        <table class="w-full text-xs">
          <thead class="text-slate-500 border-b">
            <tr><th class="text-left py-2">Tiket</th><th class="text-left">Nama</th><th class="text-left">Kategori</th><th class="text-left">Status</th><th class="text-left">Waktu</th></tr>
          </thead>
          <tbody>
          <?php if (!$peng_terbaru): ?>
            <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada pengaduan.</td></tr>
          <?php else: foreach ($peng_terbaru as $r): ?>
            <tr class="border-b last:border-b-0">
              <td class="py-2 font-mono font-bold"><?php echo h($r['tiket']); ?></td>
              <td><?php echo h($r['nama']); ?></td>
              <td><?php echo h($r['kategori']); ?></td>
              <td><span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-bold"><?php echo h($r['status']); ?></span></td>
              <td class="text-slate-500"><?php echo date('d M Y H:i', strtotime($r['created_at'])); ?></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Grafik -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Pengaduan per Bulan (12 bulan)</h3>
            <canvas id="cPengBulan" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Pengaduan per Status</h3>
            <canvas id="cPengaduan" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Grafik Pengunjung (30 Hari)</h3>
            <canvas id="cVisit" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Berita per Bulan</h3>
            <canvas id="cBerita" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Dokumen per Kategori</h3>
            <canvas id="cDokumen" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow">
            <h3 class="font-bold text-slate-700 text-sm">Penduduk per Jenis Kelamin</h3>
            <canvas id="cPenduduk" height="120"></canvas>
        </div>
    </div>
</section>
<script>
const _visit    = <?php echo json_encode($visitors); ?>;
const _berita   = <?php echo json_encode($berita_bulan); ?>;
const _pengB    = <?php echo json_encode($pengaduan_bulan); ?>;
const _peng     = <?php echo json_encode($pengaduan_status_chart); ?>;
const _dok      = <?php echo json_encode($dokumen_kat); ?>;
const _pend     = <?php echo json_encode($penduduk_jk); ?>;
const brand = { blue:'#2a6f97', gold:'#ffb703', teal:'#00a896', rose:'#e11d48', purple:'#7c3aed', sky:'#00b4d8' };

new Chart(document.getElementById('cVisit'), {type:'line',
    data:{labels:_visit.map(r=>r.d), datasets:[{label:'Pengunjung', data:_visit.map(r=>r.c), borderColor:brand.blue, backgroundColor:brand.blue+'33', tension:.35, fill:true}]},
    options:{plugins:{legend:{display:false}}}});
new Chart(document.getElementById('cBerita'), {type:'bar',
    data:{labels:_berita.map(r=>r.m), datasets:[{label:'Berita', data:_berita.map(r=>r.c), backgroundColor:brand.teal}]}});
new Chart(document.getElementById('cPengBulan'), {type:'bar',
    data:{labels:_pengB.map(r=>r.m), datasets:[{label:'Pengaduan', data:_pengB.map(r=>r.c), backgroundColor:brand.purple}]}});
new Chart(document.getElementById('cPengaduan'), {type:'doughnut',
    data:{labels:_peng.map(r=>r.status), datasets:[{data:_peng.map(r=>r.c), backgroundColor:['#f59e0b','#0ea5e9','#7c3aed','#10b981','#ef4444']}]}});
new Chart(document.getElementById('cDokumen'), {type:'polarArea',
    data:{labels:_dok.map(r=>r.k), datasets:[{data:_dok.map(r=>r.c), backgroundColor:['#2a6f97','#00a896','#ffb703','#e11d48','#7c3aed','#00b4d8','#f97316','#22c55e']}]}});
new Chart(document.getElementById('cPenduduk'), {type:'pie',
    data:{labels:_pend.map(r=>r.j||'-'), datasets:[{data:_pend.map(r=>r.c), backgroundColor:['#2a6f97','#e11d48']}]}});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
