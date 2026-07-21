<?php
/**
 * Widget pencarian global untuk navbar.
 * Menampilkan kotak search yang mem-post GET ke search.php.
 */
?>
<form action="<?php echo BASE_URL; ?>search.php" method="get"
      class="hidden md:flex items-center bg-white/10 hover:bg-white/15 focus-within:bg-white/20 rounded-full pl-3 pr-1 py-1 transition-colors">
    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-200"></i>
    <input type="text" name="q" required maxlength="80"
           value="<?php echo h($_GET['q'] ?? ''); ?>"
           placeholder="Cari berita, agenda, dokumen…"
           class="bg-transparent text-white placeholder-slate-300 text-xs px-2 py-1 w-56 focus:outline-none" />
    <button type="submit" class="bg-brand-gold text-brand-dark text-[10px] font-extrabold px-3 py-1 rounded-full uppercase">Cari</button>
</form>
