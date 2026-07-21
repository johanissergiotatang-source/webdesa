<?php
http_response_code(500);
if (!defined('BASE_URL')) { @require_once __DIR__ . '/config/config.php'; }
$base = defined('BASE_URL') ? BASE_URL : '/';
?><!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>500 · Terjadi Kesalahan Server — Negeri Latuhalat</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>body{font-family:'Plus Jakarta Sans',sans-serif;background:linear-gradient(135deg,#0B2E4F,#0F4C75)}.display{font-family:'Playfair Display',serif}</style>
</head><body class="min-h-screen flex items-center justify-center p-6 text-white">
<div class="max-w-lg text-center">
  <div class="w-24 h-24 mx-auto rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center shadow-2xl mb-6"><i class="bi bi-exclamation-octagon-fill text-4xl"></i></div>
  <p class="text-sm font-bold text-white/60 uppercase tracking-widest">Error 500</p>
  <h1 class="display text-5xl mt-2">Terjadi Kesalahan Server</h1>
  <p class="text-white/70 mt-3 leading-relaxed">Sistem sedang mengalami gangguan. Silakan coba kembali beberapa saat lagi.</p>
  <div class="mt-6 flex flex-wrap gap-2 justify-center">
    <a href="<?=htmlspecialchars($base)?>index.php" class="px-5 py-2.5 rounded-xl bg-white text-[#0B2E4F] font-bold text-sm hover:bg-[#D4A24C] transition"><i class="bi bi-house-door-fill"></i> Beranda</a>
    <a href="javascript:history.back()" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 font-bold text-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div></body></html>
