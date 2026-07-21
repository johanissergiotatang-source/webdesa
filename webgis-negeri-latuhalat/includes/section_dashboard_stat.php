<?php /* Section tambahan: Dashboard Statistik lengkap + Counter Animation (v3) */ ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-8">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-blue/10 text-brand-blue border border-brand-blue/20">
            <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 mr-1.5"></i> Dashboard Statistik
        </span>
        <h2 class="mt-3 font-display text-2xl sm:text-3xl font-extrabold text-brand-dark">Negeri Latuhalat dalam Angka</h2>
        <p class="text-xs text-slate-500 mt-1">Data diperbarui secara berkala dari sistem administrasi negeri.</p>
    </div>

    <?php
    // Statistik tambahan (aman jika tabel belum lengkap)
    function _c(PDO $p, $sql, $def=0) { try { return (int)$p->query($sql)->fetchColumn(); } catch (Throwable $e) { return $def; } }
    $s_laki   = _c($pdo, "SELECT COUNT(*) FROM penduduk WHERE jenis_kelamin='Laki-laki'");
    $s_pr     = _c($pdo, "SELECT COUNT(*) FROM penduduk WHERE jenis_kelamin='Perempuan'");
    $s_ibadah = (int)get_setting($pdo, 'village_ibadah', '7');
    $s_sekolah= (int)get_setting($pdo, 'village_sekolah', '5');
    $s_faskes = (int)get_setting($pdo, 'village_faskes', '3');
    $s_luas   = get_setting($pdo, 'village_area_km2', '5.20');
    $s_rtrw   = get_setting($pdo, 'village_rt_rw', '12 RT / 4 RW');
    $s_berita = _c($pdo, "SELECT COUNT(*) FROM berita");
    $s_agenda = _c($pdo, "SELECT COUNT(*) FROM agenda");
    $s_wisata = $total_wisata ?? _c($pdo, "SELECT COUNT(*) FROM wisata");
    $s_umkm   = $total_umkm   ?? _c($pdo, "SELECT COUNT(*) FROM umkm");
    $stat_cards = [
        ['users','Total Penduduk',$total_penduduk ?? 0,'blue'],
        ['user','Laki-laki',$s_laki,'sky'],
        ['user-round','Perempuan',$s_pr,'rose'],
        ['home','Kepala Keluarga',$total_kk ?? 0,'amber'],
        ['map','Luas Wilayah (km²)',$s_luas,'emerald'],
        ['grid-3x3','RT / RW',$s_rtrw,'teal'],
        ['store','UMKM',$s_umkm,'purple'],
        ['church','Tempat Ibadah',$s_ibadah,'orange'],
        ['school','Sekolah',$s_sekolah,'cyan'],
        ['heart-pulse','Fasilitas Kesehatan',$s_faskes,'rose'],
        ['palmtree','Wisata',$s_wisata,'lime'],
        ['newspaper','Berita',$s_berita,'indigo'],
        ['calendar','Agenda',$s_agenda,'yellow'],
    ];
    ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
        <?php foreach ($stat_cards as $c): ?>
        <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
            <div class="w-9 h-9 rounded-xl bg-<?php echo $c[3]; ?>-50 text-<?php echo $c[3]; ?>-600 flex items-center justify-center">
                <i data-lucide="<?php echo $c[0]; ?>" class="w-4 h-4"></i>
            </div>
            <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold mt-3"><?php echo h($c[1]); ?></p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1 js-counter" data-target="<?php echo h((string)$c[2]); ?>">
                <?php echo is_numeric($c[2]) ? '0' : h((string)$c[2]); ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<script>
// Counter animation (respects reduced-motion)
(function(){
    const els = document.querySelectorAll('.js-counter');
    const anim = (el) => {
        const target = el.dataset.target;
        if (!/^-?\d+(\.\d+)?$/.test(target)) { el.textContent = target; return; }
        const end = parseFloat(target);
        const isFloat = target.includes('.');
        const dur = 1200; const start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now-start)/dur);
            const eased = 1 - Math.pow(1-t, 3);
            const v = end * eased;
            el.textContent = isFloat ? v.toFixed(2) : Math.round(v).toLocaleString('id-ID');
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
        els.forEach(el => el.textContent = el.dataset.target);
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { anim(e.target); io.unobserve(e.target); } });
    }, {threshold: 0.3});
    els.forEach(el => io.observe(el));
})();
</script>
