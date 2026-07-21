<?php
require_once 'config/config.php';
require_once 'config/database.php';

function admin_home_for_role($role) {
    if ($role === 'Administrator') return 'admin/manage.php?table=users';
    if ($role === 'Raja Negeri') return 'admin/manage_raja.php';
    return 'admin/manage.php?table=berita';
}

if (isset($_SESSION['admin_user'])) {
    header('Location: ' . admin_home_for_role($_SESSION['admin_role'] ?? ''));
    exit;
}

$intended_role = trim($_GET['role'] ?? '');
$intended_role_labels = [
    'Administrator' => ['Administrator', 'rose', 'shield-lock-fill'],
    'Raja Negeri'   => ['Sekretaris Negeri (Sekdes)', 'amber', 'crown-fill'],
    'Operator Negeri' => ['Operator Negeri', 'emerald', 'pc-display'],
];
$role_meta = $intended_role_labels[$intended_role] ?? null;
$error_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error_message = "Sesi kadaluarsa. Silakan muat ulang halaman.";
    } else {
        // Rate limit per-IP: max 5 gagal / 15 menit
        if (function_exists('login_rate_limited') && login_rate_limited($pdo, client_ip())) {
            $error_message = "Terlalu banyak percobaan gagal. Coba lagi 15 menit lagi.";
        } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error_message = "Silakan lengkapi seluruh kolom.";
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                // Rate limit
                if ($user && !empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
                    $error_message = "Akun terkunci sementara. Coba lagi setelah " . date('H:i', strtotime($user['locked_until'])) . ".";
                } elseif ($user) {
                    $ok = false;
                    if (!empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
                        $ok = true;
                    } elseif (hash_equals((string)($user['password'] ?? ''), $password)) {
                        $ok = true;
                        // Upgrade password lama/plaintext ke bcrypt (abaikan bila kolom belum ada / DB belum di-upgrade)
                        try {
                            $newHash = password_hash($password, PASSWORD_BCRYPT);
                            $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$newHash, $user['id']]);
                        } catch (Throwable $e) { /* kolom password_hash belum ada, abaikan */ }
                    }
                    if ($ok) {
                        $wantRole = trim($_POST['intended_role'] ?? '');
                        if ($wantRole !== '' && ($user['role'] ?? '') !== $wantRole) {
                            $error_message = "Akun ini bukan " . h($wantRole) . ". Silakan pilih portal yang sesuai atau gunakan akun lain.";
                            audit_log($pdo, 'login_role_mismatch', 'users', $user['id'], "Diminta $wantRole, akun ini {$user['role']}");
                            // hentikan alur login
                            goto __end_login__;
                        }
                        try {
                            $pdo->prepare("UPDATE users SET failed_attempts=0, locked_until=NULL, last_login_at=NOW(), last_login_ip=? WHERE id=?")
                                ->execute([$_SERVER['REMOTE_ADDR'] ?? null, $user['id']]);
                        } catch (Throwable $e) { /* kolom audit login belum ada, abaikan */ }
                        session_regenerate_id(true);
                        $_SESSION['admin_id']   = (int)$user['id'];
                        $_SESSION['admin_user'] = $user['username']; if(function_exists('log_login_attempt')) log_login_attempt($pdo, client_ip(), $username, true);
                        $_SESSION['admin_name'] = $user['nama'] ?? $user['namaLengkap'] ?? 'Administrator';
                        $_SESSION['admin_role'] = $user['role'] ?? 'Administrator';
                        $_SESSION['admin_email']= $user['email'] ?? '';
                        $_SESSION['admin_foto'] = $user['foto'] ?? '';
                        audit_log($pdo, 'login', 'users', $user['id'], 'Login berhasil');
                        header('Location: ' . admin_home_for_role($_SESSION['admin_role'])); exit;
                    } else {
                        $attempts = (int)($user['failed_attempts'] ?? 0) + 1;
                        $lock = $attempts >= 5 ? date('Y-m-d H:i:s', time()+15*60) : null;
                        try {
                            $pdo->prepare("UPDATE users SET failed_attempts=?, locked_until=? WHERE id=?")
                                ->execute([$attempts, $lock, $user['id']]);
                        } catch (Throwable $e) { /* kolom belum ada, abaikan */ }
                        audit_log($pdo, 'login_failed', 'users', $user['id'], "Percobaan ke-$attempts");
                        $error_message = "Username atau password salah." . ($lock ? " Akun dikunci 15 menit." : " (percobaan $attempts/5)");
                    }
                } else {
                    audit_log($pdo, 'login_failed', 'users', null, "Username tidak dikenal: $username"); if(function_exists('log_login_attempt')) log_login_attempt($pdo, client_ip(), $username, false);
                    $error_message = "Username atau password salah.";
                }
                __end_login__:;
            } catch (PDOException $e) {
                $error_message = "Koneksi database terganggu: " . $e->getMessage();
            }
        }
        } // end rate-limit else
    } // end csrf-else
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Portal Admin - Negeri Latuhalat</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script>
tailwind.config={theme:{extend:{colors:{negeri:{navy:'#0B2E4F',blue:'#0F4C75',gold:'#D4A24C',sand:'#F5EFE3',ink:'#111827'}},fontFamily:{sans:['Plus Jakarta Sans','sans-serif'],display:['Playfair Display','serif']}}}}
</script>
<style>
body{font-family:'Plus Jakarta Sans',sans-serif;background:linear-gradient(135deg,#0B2E4F 0%,#0F4C75 100%);min-height:100vh}
.wave-bg{background-image:radial-gradient(circle at 20% 20%,rgba(212,162,76,.15),transparent 40%),radial-gradient(circle at 80% 80%,rgba(15,76,117,.4),transparent 50%)}
</style>
</head>
<body class="wave-bg flex items-center justify-center p-4">
<div class="w-full max-w-5xl grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-2xl bg-white">
  <div class="hidden md:flex flex-col justify-between p-10 text-white bg-gradient-to-br from-negeri-navy via-negeri-blue to-negeri-navy relative">
    <div>
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-negeri-gold flex items-center justify-center shadow-lg"><i class="bi bi-shield-fill-check text-negeri-navy text-2xl"></i></div>
        <div><p class="text-[11px] uppercase tracking-widest text-negeri-gold font-bold">Pemerintah Negeri</p><h2 class="font-display text-2xl">Latuhalat</h2></div>
      </div>
    </div>
    <div class="space-y-3">
      <h1 class="font-display text-4xl leading-tight">Selamat Datang<br><span class="text-negeri-gold">Kembali.</span></h1>
      <p class="text-sm text-white/70 leading-relaxed max-w-sm">Portal Administrasi Pemerintahan Negeri Latuhalat &mdash; Kecamatan Nusaniwe, Kota Ambon, Provinsi Maluku.</p>
    </div>
    <div class="text-[10px] uppercase tracking-widest text-white/50">&copy; <?=date('Y')?> Kantor Negeri Latuhalat</div>
    <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-negeri-gold/10 rounded-full blur-3xl"></div>
  </div>
  <div class="p-8 sm:p-12 space-y-6">
    <div>
      <h3 class="font-display text-2xl text-negeri-navy">Masuk ke Panel Admin</h3>
      <p class="text-xs text-slate-500 mt-1">Silakan gunakan akun Administrator, Operator Negeri, atau Raja Negeri (Sekdes).</p>
      <?php if($role_meta): ?>
      <div class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-<?=h($role_meta[1])?>-50 border border-<?=h($role_meta[1])?>-200 text-<?=h($role_meta[1])?>-700 text-[11px] font-bold">
        <i class="bi bi-<?=h($role_meta[2])?>"></i> Login sebagai <?=h($role_meta[0])?>
      </div>
      <?php endif; ?>
    </div>
    <?php if($error_message): ?>
    <div class="flex items-center gap-2 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
      <i class="bi bi-exclamation-triangle-fill"></i><span><?=h($error_message)?></span>
    </div><?php endif; ?>
    <form method="POST" class="space-y-4">
      <?=csrf_field()?>
      <input type="hidden" name="intended_role" value="<?=h($intended_role)?>">
      <div>
        <label class="text-xs font-bold text-slate-600 mb-1 block">Username</label>
        <div class="relative"><i class="bi bi-person absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input name="username" required autofocus class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-negeri-gold focus:border-negeri-gold outline-none"></div>
      </div>
      <div>
        <label class="text-xs font-bold text-slate-600 mb-1 block">Password</label>
        <div class="relative"><i class="bi bi-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input name="password" type="password" required class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-negeri-gold focus:border-negeri-gold outline-none"></div>
      </div>
      <button class="w-full bg-negeri-navy hover:bg-negeri-blue text-white py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-lg transition-all"><i class="bi bi-box-arrow-in-right text-negeri-gold"></i> Masuk</button>
    </form>
    <div class="text-center text-[11px] text-slate-400 pt-4 border-t border-slate-100">
      <a href="portal.php" class="hover:text-negeri-blue"><i class="bi bi-arrow-left"></i> Kembali ke Portal Peran</a> &middot; <a href="index.php" class="hover:text-negeri-blue">Beranda Publik</a>
    </div>
    <div class="p-3 rounded-xl bg-negeri-sand/60 border border-negeri-gold/30 text-[11px] text-slate-600 leading-relaxed">
      <b class="text-negeri-navy">Akun demo:</b> admin/admin123 &middot; operator/operator123 &middot; sekdes/sekdes123
    </div>
  </div>
</div>
</body></html>
