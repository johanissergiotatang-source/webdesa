<?php
/**
 * Admin sub-navigation. Sertakan setelah includes/navbar.php di setiap halaman admin.
 * Membutuhkan $pdo untuk badge pengaduan baru.
 */
$__admin_page = basename($_SERVER['SCRIPT_NAME'] ?? '');
$__peng_baru = 0;
try {
    if (isset($pdo) && $pdo instanceof PDO) {
        $__peng_baru = (int)$pdo->query("SELECT COUNT(*) FROM pengaduan WHERE status='Menunggu Verifikasi'")->fetchColumn();
    }
} catch (Throwable $e) {}

$__menu = [
    ['dashboard.php',   'Dashboard',  'layout-dashboard'],
    ['pengaduan.php',   'Pengaduan',  'megaphone'],
];
?>
<div class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 py-2 flex flex-wrap gap-2 items-center">
    <span class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mr-2">Panel Admin</span>
    <?php foreach ($__menu as $m):
        $active = $__admin_page === $m[0]; ?>
      <a href="<?php echo BASE_URL . 'admin/' . $m[0]; ?>"
         class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border transition
            <?php echo $active ? 'bg-brand-dark text-white border-brand-dark' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-blue'; ?>">
        <i data-lucide="<?php echo $m[2]; ?>" class="w-3.5 h-3.5"></i>
        <?php echo $m[1]; ?>
        <?php if ($m[0]==='pengaduan.php' && $__peng_baru>0): ?>
          <span class="ml-1 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold"><?php echo $__peng_baru; ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
    <div class="ml-auto flex items-center gap-2 text-[11px] text-slate-500">
      <span>Login sebagai <strong><?php echo h($_SESSION['admin_name'] ?? $_SESSION['admin_user'] ?? 'Admin'); ?></strong></span>
      <a href="<?php echo BASE_URL; ?>admin/logout.php" onclick="return confirm('Keluar?')" class="text-rose-600 font-bold hover:underline">Logout</a>
    </div>
  </div>
</div>
