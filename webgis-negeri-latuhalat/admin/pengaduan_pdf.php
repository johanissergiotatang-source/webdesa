<?php
/**
 * ADMIN — Cetak Laporan Pengaduan (HTML print-friendly → Save as PDF via browser).
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_admin();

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

$stmt = $pdo->prepare("SELECT * FROM pengaduan $sqlWhere ORDER BY created_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$total   = count($rows);
$byStat = ['Menunggu Verifikasi'=>0,'Diproses'=>0,'Dalam Penanganan'=>0,'Selesai'=>0,'Ditolak'=>0];
foreach ($rows as $r) { if (isset($byStat[$r['status']])) $byStat[$r['status']]++; }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Pengaduan — Negeri Latuhalat</title>
<style>
  *{box-sizing:border-box}
  body{font-family:"Segoe UI",Arial,sans-serif;color:#111;margin:24px;font-size:12px}
  h1{margin:0;font-size:18px}
  h2{font-size:13px;margin:16px 0 6px}
  .muted{color:#666;font-size:11px}
  .box{border:1px solid #ddd;padding:10px 12px;border-radius:6px;margin:10px 0;background:#fafafa}
  table{width:100%;border-collapse:collapse;margin-top:8px}
  th,td{border:1px solid #ccc;padding:6px 8px;vertical-align:top;text-align:left}
  th{background:#f2f2f2;font-size:11px;text-transform:uppercase;letter-spacing:.5px}
  .pill{display:inline-block;padding:2px 8px;border-radius:999px;font-size:10px;font-weight:700;background:#eef}
  .stats{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0}
  .stat{flex:1;min-width:140px;border:1px solid #ddd;border-radius:6px;padding:8px 10px;background:#fff}
  .stat b{font-size:16px;display:block}
  .toolbar{margin:16px 0;display:flex;gap:8px}
  .btn{background:#2a6f97;color:#fff;padding:6px 12px;border:0;border-radius:4px;cursor:pointer;font-weight:700}
  @media print{ .toolbar{display:none} body{margin:12mm} }
</style>
</head>
<body>
<div class="toolbar">
  <button class="btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
  <button class="btn" style="background:#666" onclick="window.close()">Tutup</button>
</div>

<h1>Laporan Pengaduan Masyarakat</h1>
<div class="muted">Negeri Latuhalat • Dicetak: <?php echo date('d M Y H:i'); ?></div>

<div class="box">
  <b>Filter Aktif:</b>
  Status: <?php echo h($f_status ?: 'Semua'); ?> •
  Kategori: <?php echo h($f_kategori ?: 'Semua'); ?> •
  Periode: <?php echo h($f_dari ?: '—'); ?> s/d <?php echo h($f_sampai ?: '—'); ?>
  <?php if ($q): ?> • Pencarian: "<?php echo h($q); ?>"<?php endif; ?>
</div>

<div class="stats">
  <div class="stat"><span class="muted">Total</span><b><?php echo $total; ?></b></div>
  <?php foreach ($byStat as $k=>$v): ?>
    <div class="stat"><span class="muted"><?php echo h($k); ?></span><b><?php echo $v; ?></b></div>
  <?php endforeach; ?>
</div>

<h2>Detail Pengaduan</h2>
<table>
  <thead>
    <tr><th>#</th><th>Tanggal</th><th>Tiket</th><th>Pelapor</th><th>Kategori</th><th>Judul & Isi</th><th>Lokasi</th><th>Status</th></tr>
  </thead>
  <tbody>
  <?php if (!$rows): ?>
    <tr><td colspan="8" style="text-align:center;color:#999;padding:20px">Tidak ada data.</td></tr>
  <?php else: $i=1; foreach ($rows as $r): ?>
    <tr>
      <td><?php echo $i++; ?></td>
      <td><?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?></td>
      <td style="font-family:monospace;font-weight:700"><?php echo h($r['tiket']); ?></td>
      <td><?php echo h($r['nama']); ?><br><span class="muted"><?php echo h($r['no_hp']); ?></span></td>
      <td><?php echo h($r['kategori']); ?></td>
      <td><b><?php echo h($r['judul']); ?></b><br><?php echo nl2br(h(mb_strimwidth($r['isi'],0,240,'…'))); ?></td>
      <td>
        <?php echo h($r['lokasi'] ?: '-'); ?>
        <?php if ($r['latitude'] && $r['longitude']): ?><br><span class="muted"><?php echo $r['latitude']; ?>, <?php echo $r['longitude']; ?></span><?php endif; ?>
      </td>
      <td><span class="pill"><?php echo h($r['status']); ?></span></td>
    </tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>

<p class="muted" style="margin-top:24px">— Akhir Laporan —</p>
<script>window.addEventListener('load', ()=> setTimeout(()=>window.print(), 400));</script>
</body>
</html>
