<?php
/**
 * CEK STATUS PENGADUAN — publik, dengan nomor tiket + PIN.
 */
$page_title = "Cek Status Pengaduan";
require_once 'config/config.php';
require_once 'config/database.php';

$result = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { $error = "Sesi kadaluarsa."; }
    else {
        $tiket = strtoupper(sanitize_text($_POST['tiket'] ?? '', 30));
        $pin   = trim($_POST['pin'] ?? '');
        $stmt = $pdo->prepare("SELECT * FROM pengaduan WHERE tiket=? LIMIT 1");
        $stmt->execute([$tiket]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($pin, $row['pin'])) {
            $error = "Nomor tiket atau PIN tidak cocok.";
        } else {
            $result = $row;
            $c = $pdo->prepare("SELECT * FROM pengaduan_komentar WHERE pengaduan_id=? ORDER BY created_at ASC");
            $c->execute([$row['id']]);
            $result['komentar'] = $c->fetchAll();
        }
    }
}

$status_colors = [
    'Menunggu Verifikasi' => 'bg-slate-100 text-slate-700',
    'Diproses'            => 'bg-amber-100 text-amber-800',
    'Dalam Penanganan'    => 'bg-sky-100 text-sky-800',
    'Selesai'             => 'bg-emerald-100 text-emerald-800',
    'Ditolak'             => 'bg-rose-100 text-rose-800',
];

include 'includes/header.php';
include 'includes/navbar.php';
?>
<section class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="font-display text-3xl font-extrabold text-brand-dark text-center">Cek Status Pengaduan</h1>
    <p class="text-center text-sm text-slate-500 mt-1">Masukkan nomor tiket dan PIN yang Anda terima saat mengirim pengaduan.</p>

    <form method="post" class="mt-6 bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
        <?php echo csrf_field(); ?>
        <div class="grid sm:grid-cols-2 gap-4">
            <input required name="tiket" placeholder="PGD-YYYYMMDD-XXXX" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono uppercase">
            <input required name="pin" placeholder="PIN" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono uppercase">
        </div>
        <button class="w-full bg-brand-dark hover:bg-brand-medium text-white font-bold text-sm py-3 rounded-lg">Cek Status</button>
        <?php if ($error): ?><p class="text-xs text-rose-600 text-center"><?php echo h($error); ?></p><?php endif; ?>
    </form>

    <?php if ($result): ?>
        <div class="mt-8 bg-white rounded-2xl shadow border border-slate-100 p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] uppercase text-slate-400 font-bold">Tiket</p>
                    <p class="font-mono font-extrabold text-brand-dark"><?php echo h($result['tiket']); ?></p>
                </div>
                <span class="text-[11px] font-extrabold px-3 py-1 rounded-full <?php echo $status_colors[$result['status']] ?? 'bg-slate-100'; ?>">
                    <?php echo h($result['status']); ?>
                </span>
            </div>
            <h3 class="mt-4 font-bold text-slate-800"><?php echo h($result['judul']); ?></h3>
            <p class="text-xs text-slate-500 mt-1"><?php echo h($result['kategori']); ?> • <?php echo h($result['created_at']); ?></p>
            <p class="text-sm text-slate-700 mt-3 whitespace-pre-line"><?php echo h($result['isi']); ?></p>

            <?php if (!empty($result['komentar'])): ?>
                <div class="mt-6 border-t border-slate-100 pt-4 space-y-3">
                    <p class="text-xs font-bold text-slate-600 uppercase">Tanggapan Admin</p>
                    <?php foreach ($result['komentar'] as $k): ?>
                        <div class="bg-slate-50 rounded-lg p-3">
                            <p class="text-[11px] text-slate-500 font-bold"><?php echo h($k['oleh'] ?? 'Admin'); ?> • <?php echo h($k['created_at']); ?></p>
                            <p class="text-sm text-slate-700 mt-1 whitespace-pre-line"><?php echo h($k['komentar']); ?></p>
                            <?php if (!empty($k['foto'])): ?>
                                <img src="<?php echo UPLOAD_URL . h($k['foto']); ?>" class="mt-2 rounded-lg max-h-48">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
