<?php
// Auto-injected: statistik pengunjung + tombol WhatsApp Business.
// File tetap dipertahankan (di-include oleh semua halaman).
include __DIR__ . '/visitor_track.php';
include __DIR__ . '/whatsapp_button.php';
?>
<!-- Lucide Icon Renderer -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    if (window.lucide) { lucide.createIcons(); }
</script>

<footer class="mt-auto bg-brand-dark text-slate-200 border-t-4 border-brand-gold">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center p-1">
                    <div class="w-full h-full bg-brand-dark rounded-full flex items-center justify-center text-[10px] font-bold text-white">LHG</div>
                </div>
                <div class="leading-tight">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-white">Negeri Latuhalat</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Kec. Nusaniwe • Ambon</p>
                </div>
            </div>
            <div class="text-center md:text-right">
                <p class="text-xs text-slate-300">
                    &copy; <?php echo date('Y'); ?>
                    <strong class="text-brand-gold">Institut Agama Kristen Negeri (IAKN) Ambon</strong>.
                    Seluruh hak cipta dilindungi.
                </p>
                <p class="text-[10px] text-slate-400 mt-1">
                    Portal Resmi & WebGIS Pemerintah Negeri Latuhalat
                </p>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
