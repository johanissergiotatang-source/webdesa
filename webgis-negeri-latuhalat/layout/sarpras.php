<?php
$page_title = "Sarana & Prasarana";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil sarana prasarana
try {
    $stmt = $pdo->query("SELECT * FROM sarana_prasarana ORDER BY jenis ASC, nama ASC");
    $sarpras_items = $stmt->fetchAll();

    // Grouping berdasarkan jenis untuk statistik mini
    $stats = [];
    foreach ($sarpras_items as $item) {
        $stats[$item['jenis']] = ($stats[$item['jenis']] ?? 0) + 1;
    }

} catch (PDOException $e) {
    $sarpras_items = [];
    $stats = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Inventaris Sarana & Prasarana
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Daftar inventaris aset fisik milik desa, sarana ibadah, fasilitas kesehatan, sekolah, dan prasarana publik di Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

    <!-- Statistik Mini -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
            <span class="block text-2xl font-black text-brand-dark"><?php echo count($sarpras_items); ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Total Fasilitas</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
            <span class="block text-2xl font-black text-cyan-600"><?php echo h($stats['Pendidikan'] ?? 0); ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Sekolah & Edukasi</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
            <span class="block text-2xl font-black text-rose-600"><?php echo h($stats['Kesehatan'] ?? 0); ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Poskesdes / Posyandu</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
            <span class="block text-2xl font-black text-teal-600"><?php echo h($stats['Keagamaan'] ?? 0); ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Gereja & Ibadah</span>
        </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-md flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-auto">
            <h3 class="font-extrabold text-slate-800 text-sm">Cari & Saring Sarpras</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Temukan fasilitas umum terdekat berdasarkan jenisnya</p>
        </div>
        <div class="flex flex-col sm:flex-row w-full md:w-auto gap-3">
            <div class="relative flex-1 sm:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                </span>
                <input type="text" id="sarprasSearch" placeholder="Cari nama sarana..." 
                       class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
            <select id="sarprasFilter" class="px-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue text-slate-600 font-bold">
                <option value="Semua">Semua Kategori</option>
                <?php foreach (array_keys($stats) as $jenis): ?>
                    <option value="<?php echo h($jenis); ?>"><?php echo h($jenis); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Sarpras Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="sarprasGrid">
        <?php if (empty($sarpras_items)): ?>
            <div class="col-span-3 text-center py-12 text-slate-400 italic bg-white rounded-3xl border border-slate-100">
                Belum ada data sarana prasarana yang diisikan.
            </div>
        <?php else: ?>
            <?php foreach ($sarpras_items as $item): ?>
                <div class="bg-white rounded-2xl border border-slate-100 shadow-md p-6 flex flex-col justify-between transition-transform hover:-translate-y-1 sarpras-card" 
                     data-jenis="<?php echo h($item['jenis']); ?>" 
                     data-nama="<?php echo h(strtolower($item['nama'])); ?>">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[9px] font-extrabold uppercase tracking-wider bg-brand-dark/5 text-brand-dark">
                                <?php echo h($item['jenis']); ?>
                            </span>
                            <span class="inline-flex items-center text-[10px] font-bold <?php echo (($item['kondisi'] ?? 'Baik') === 'Baik' ? 'text-emerald-600' : 'text-amber-600'); ?>">
                                <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5"></span>
                                Kondisi: <?php echo h($item['kondisi'] ?? 'Baik'); ?>
                            </span>
                        </div>

                        <div class="space-y-1.5">
                            <h4 class="font-extrabold text-slate-800 text-sm tracking-tight leading-snug"><?php echo h($item['nama']); ?></h4>
                            <p class="text-xs text-slate-500 leading-relaxed flex items-start">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 mr-1.5 shrink-0 mt-0.5"></i>
                                <?php echo h($item['alamat']); ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($item['latitude'] && $item['longitude']): ?>
                        <div class="border-t border-slate-50 mt-5 pt-4 flex justify-between items-center text-[10px]">
                            <span class="text-slate-400 font-mono">Lat: <?php echo h(round($item['latitude'], 4)); ?>, Lng: <?php echo h(round($item['longitude'], 4)); ?></span>
                            <a href="webgis.php?lat=<?php echo $item['latitude']; ?>&lng=<?php echo $item['longitude']; ?>" 
                               class="inline-flex items-center font-bold text-brand-blue hover:underline">
                                Lihat di Peta <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('sarprasSearch');
    const filterSelect = document.getElementById('sarprasFilter');
    const cards = document.querySelectorAll('.sarpras-card');

    function performSearchAndFilter() {
        const query = searchInput.value.toLowerCase();
        const selectedJenis = filterSelect.value;

        cards.forEach(card => {
            const nama = card.getAttribute('data-nama');
            const jenis = card.getAttribute('data-jenis');

            const matchesSearch = nama.includes(query);
            const matchesFilter = selectedJenis === 'Semua' || jenis === selectedJenis;

            if (matchesSearch && matchesFilter) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', performSearchAndFilter);
    if (filterSelect) filterSelect.addEventListener('change', performSearchAndFilter);
});
</script>

<?php include 'includes/footer.php'; ?>
