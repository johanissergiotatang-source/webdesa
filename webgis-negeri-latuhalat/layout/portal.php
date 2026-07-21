<?php
require_once __DIR__ . '/config/config.php';

$logged_in  = isset($_SESSION['admin_user']);
$logged_role = $_SESSION['admin_role'] ?? '';
$logged_name = $_SESSION['admin_name'] ?? ($_SESSION['admin_user'] ?? '');

// Kalau user pilih role "User" (publik) -> langsung ke beranda
if (($_GET['as'] ?? '') === 'user') {
    setcookie('portal_choice', 'user', time() + 86400 * 7, '/');
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portal Negeri Latuhalat &mdash; Pilih Akses</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script>
tailwind.config={theme:{extend:{colors:{negeri:{navy:'#0B2E4F',blue:'#0F4C75',gold:'#D4A24C',sand:'#F5EFE3'}},fontFamily:{sans:['Plus Jakarta Sans','sans-serif'],display:['Playfair Display','serif']}}}}
</script>
<style>
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:radial-gradient(circle at 20% 20%,rgba(212,162,76,.18),transparent 45%),radial-gradient(circle at 80% 80%,rgba(15,76,117,.35),transparent 50%),linear-gradient(135deg,#0B2E4F 0%,#0F4C75 100%);color:#fff}
.font-display{font-family:'Playfair Display',serif}
.role-card{transition:transform .25s ease, box-shadow .25s ease}
.role-card:hover{transform:translateY(-6px);box-shadow:0 25px 55px -20px rgba(0,0,0,.45)}
</style>
</head>
<body class="flex items-center justify-center p-4">
<div class="w-full max-w-6xl">
  <div class="text-center mb-10">
    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur">
      <div class="w-8 h-8 rounded-full bg-negeri-gold flex items-center justify-center"><i class="bi bi-shield-fill-check text-negeri-navy"></i></div>
      <span class="text-xs font-bold uppercase tracking-widest text-negeri-gold">Portal Resmi Pemerintah Negeri</span>
    </div>
    <h1 class="font-display text-4xl sm:text-5xl mt-5">Selamat Datang di <span class="text-negeri-gold">Negeri Latuhalat</span></h1>
    <p class="mt-3 text-sm text-white/70 max-w-xl mx-auto">Silakan pilih peran akses Anda untuk melanjutkan. Warga umum tidak perlu login &mdash; sedangkan Administrator, Kepala Negeri (Raja) & Sekretaris Negeri (Sekdes), dan Operator wajib masuk melalui login khusus.</p>
    <?php if ($logged_in): ?>
      <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-xs font-bold">
        <i class="bi bi-person-check-fill"></i>
        Anda sudah masuk sebagai <?=h($logged_name)?> (<?=h($logged_role)?>) &middot;
        <a href="<?=BASE_URL?>admin/index.php" class="underline hover:text-white">Buka Panel</a> &middot;
        <a href="<?=BASE_URL?>admin/logout.php" class="underline hover:text-white">Logout</a>
      </div>
    <?php endif; ?>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    <!-- USER PUBLIK -->
    <a href="?as=user" class="role-card block rounded-3xl bg-white/95 text-negeri-navy p-6 shadow-xl">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-lg"><i class="bi bi-people-fill text-2xl"></i></div>
      <h3 class="font-display text-xl mt-4">Warga / Publik</h3>
      <p class="text-xs text-slate-500 mt-1">Akses tanpa login. Lihat berita, peta WebGIS, pariwisata, UMKM, verifikasi bansos, dan layanan publik.</p>
      <div class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-negeri-blue">Masuk sebagai Warga <i class="bi bi-arrow-right"></i></div>
    </a>

    <!-- ADMIN -->
    <a href="login.php?role=Administrator" class="role-card block rounded-3xl bg-white/95 text-negeri-navy p-6 shadow-xl">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-red-600 text-white flex items-center justify-center shadow-lg"><i class="bi bi-shield-lock-fill text-2xl"></i></div>
      <h3 class="font-display text-xl mt-4">Administrator</h3>
      <p class="text-xs text-slate-500 mt-1">Akses penuh: manajemen user, audit log, seluruh modul data dan pengaturan sistem.</p>
      <div class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-rose-600">Login Admin <i class="bi bi-box-arrow-in-right"></i></div>
    </a>

    <!-- SEKDES -->
    <a href="login.php?role=Raja%20Negeri" class="role-card block rounded-3xl bg-white/95 text-negeri-navy p-6 shadow-xl">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-lg"><i class="bi bi-crown-fill text-2xl"></i></div>
      <h3 class="font-display text-xl mt-4">Sekretaris Negeri (Sekdes)</h3>
      <p class="text-xs text-slate-500 mt-1">Kelola profil kepemimpinan, verifikasi pengumuman, tinjau laporan &amp; pengesahan dokumen.</p>
      <div class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-amber-600">Login Sekdes <i class="bi bi-box-arrow-in-right"></i></div>
    </a>

    <!-- OPERATOR -->
    <a href="login.php?role=Operator%20Negeri" class="role-card block rounded-3xl bg-white/95 text-negeri-navy p-6 shadow-xl">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-lg"><i class="bi bi-pc-display text-2xl"></i></div>
      <h3 class="font-display text-xl mt-4">Operator Negeri</h3>
      <p class="text-xs text-slate-500 mt-1">Input harian: berita, agenda, pengumuman, galeri, UMKM, wisata, sarana &amp; prasarana.</p>
      <div class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-emerald-600">Login Operator <i class="bi bi-box-arrow-in-right"></i></div>
    </a>
  </div>

  <div class="mt-10 text-center text-[11px] uppercase tracking-widest text-white/50">
    &copy; <?=date('Y')?> Kantor Negeri Latuhalat &middot; Kec. Nusaniwe, Kota Ambon, Maluku
  </div>
</div>
</body></html>
