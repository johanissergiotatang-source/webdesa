<?php
$page_title = "Kelembagaan Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data kelembagaan dari database
try {
    $stmt = $pdo->query("SELECT * FROM kelembagaan ORDER BY kategori ASC, nama ASC");
    $kelembagaan_list = $stmt->fetchAll();
    
    // Hitung statistik
    $total_lembaga = count($kelembagaan_list);
    $total_aktif = 0;
    $total_anggota = 0;
    foreach ($kelembagaan_list as $l) {
        if (strtolower($l['status']) === 'aktif') {
            $total_aktif++;
        }
        $total_anggota += intval($l['jumlahAnggota'] ?? 0);
    }
} catch (PDOException $e) {
    $kelembagaan_list = [];
    $total_lembaga = 0;
    $total_aktif = 0;
    $total_anggota = 0;
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Kelembagaan Negeri Latuhalat
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Sinergi lembaga adat Saniri Negeri, lembaga sosial kemasyarakatan PKK, Karang Taruna, RT/RW, dan kelompok ekonomi tani/nelayan dalam pembangunan Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center flex flex-col justify-center items-center space-y-1">
            <div class="w-10 h-10 bg-brand-dark/10 text-brand-dark rounded-xl flex items-center justify-center mb-1">
                <i data-lucide="network" class="w-5 h-5"></i>
            </div>
            <span class="block text-2xl font-black text-brand-dark"><?php echo $total_lembaga; ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Total Instansi Lembaga</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center flex flex-col justify-center items-center space-y-1">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-1">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
            <span class="block text-2xl font-black text-emerald-600"><?php echo $total_aktif; ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Lembaga Aktif</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center flex flex-col justify-center items-center space-y-1">
            <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-1">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <span class="block text-2xl font-black text-amber-600"><?php echo number_format($total_anggota, 0, ',', '.'); ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Total Kader & Anggota</span>
        </div>
    </div>

    <!-- Filter & Search Controls -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-md flex flex-col lg:flex-row justify-between items-center gap-6">
        <div class="space-y-1 text-center lg:text-left">
            <h3 class="font-extrabold text-slate-800 text-sm">Eksplorasi Kelembagaan</h3>
            <p class="text-[11px] text-slate-400">Pilih kategori atau ketik kata kunci untuk menyaring pengurus kelembagaan desa</p>
        </div>
        
        <div class="flex flex-col sm:flex-row w-full lg:w-auto gap-3 items-center">
            <!-- Category Filter -->
            <select id="kategoriFilter" class="w-full sm:w-60 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue text-slate-700 font-semibold">
                <option value="ALL">Semua Kategori Lembaga</option>
                <option value="Kelembagaan Adat & Perempuan">Kelembagaan Adat & Perempuan</option>
                <option value="Kelembagaan Kepemudaan">Kelembagaan Kepemudaan</option>
                <option value="Lembaga Ekonomi">Lembaga Ekonomi</option>
                <option value="Kelembagaan Sosial">Kelembagaan Sosial</option>
                <option value="Lembaga Tani & Nelayan">Lembaga Tani & Nelayan</option>
            </select>

            <!-- Search input -->
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                </span>
                <input type="text" id="lembagaSearchInput" placeholder="Cari nama lembaga atau ketua..." 
                       class="w-full pl-9 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="lembagaGrid">
        <?php if (empty($kelembagaan_list)): ?>
            <div class="col-span-full bg-white rounded-3xl border border-slate-100 shadow-sm p-12 text-center text-slate-400 italic">
                Belum ada data lembaga terdaftar di database kependudukan.
            </div>
        <?php else: ?>
            <?php foreach ($kelembagaan_list as $l): ?>
                <?php 
                $nama = $l['nama'] ?? 'Nama Lembaga';
                $kategori = $l['kategori'] ?? 'Kategori';
                $ketua = $l['ketua'] ?? 'Nama Ketua';
                $sk = $l['sk'] ?? '-';
                $jumlah = $l['jumlahAnggota'] ?? 0;
                $masa = $l['masaJabatan'] ?? '-';
                $status = $l['status'] ?? 'Aktif';
                
                // Color mapping for categories
                $cat_class = 'bg-slate-50 text-slate-600 border-slate-100';
                if ($kategori === 'Kelembagaan Adat & Perempuan') $cat_class = 'bg-rose-50 text-rose-700 border border-rose-100';
                elseif ($kategori === 'Kelembagaan Kepemudaan') $cat_class = 'bg-amber-50 text-amber-700 border border-amber-100';
                elseif ($kategori === 'Lembaga Ekonomi') $cat_class = 'bg-blue-50 text-blue-700 border border-blue-100';
                elseif ($kategori === 'Kelembagaan Sosial') $cat_class = 'bg-purple-50 text-purple-700 border border-purple-100';
                elseif ($kategori === 'Lembaga Tani & Nelayan') $cat_class = 'bg-emerald-50 text-emerald-700 border border-emerald-100';
                ?>
                <div class="bg-white rounded-3xl border border-slate-150/70 shadow-lg hover:shadow-xl transition-all duration-300 p-6 flex flex-col justify-between gap-5 class-lembaga-card" 
                     data-kategori="<?php echo h($kategori); ?>">
                    
                    <!-- Head -->
                    <div class="space-y-2.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider <?php echo $cat_class; ?>">
                            <?php echo h($kategori); ?>
                        </span>
                        <h4 class="font-extrabold text-slate-900 text-sm leading-snug card-nama"><?php echo h($nama); ?></h4>
                    </div>

                    <!-- Details -->
                    <div class="border-t border-slate-100 pt-4 space-y-3 text-[11px] text-slate-500 font-semibold">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Nama Ketua</span>
                            <span class="text-slate-800 font-bold card-ketua"><?php echo h($ketua); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Nomor SK Pendirian</span>
                            <span class="text-slate-700 font-mono text-[10px]"><?php echo h($sk); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Jumlah Anggota</span>
                            <span class="text-brand-medium font-bold"><?php echo h($jumlah); ?> Orang</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Masa Jabatan</span>
                            <span class="text-slate-700 font-medium"><?php echo h($masa); ?></span>
                        </div>
                    </div>

                    <!-- Footer card status -->
                    <div class="border-t border-slate-50 pt-3.5 flex justify-between items-center">
                        <span class="text-[10px] text-slate-400 font-bold">Status Keaktifan</span>
                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider <?php echo strtolower($status) === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700'; ?>">
                            <?php echo h($status); ?>
                        </span>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const kategoriFilter = document.getElementById('kategoriFilter');
    const searchInput = document.getElementById('lembagaSearchInput');
    const cards = document.querySelectorAll('.class-lembaga-card');

    function applyFilters() {
        const selectedCat = kategoriFilter ? kategoriFilter.value : 'ALL';
        const query = searchInput ? searchInput.value.toLowerCase() : '';

        cards.forEach(card => {
            const cardCat = card.getAttribute('data-kategori');
            const name = card.querySelector('.card-nama').textContent.toLowerCase();
            const leader = card.querySelector('.card-ketua').textContent.toLowerCase();

            const matchCat = (selectedCat === 'ALL' || cardCat === selectedCat);
            const matchQuery = (name.includes(query) || leader.includes(query));

            if (matchCat && matchQuery) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    if (kategoriFilter) kategoriFilter.addEventListener('change', applyFilters);
    if (searchInput) searchInput.addEventListener('input', applyFilters);
});
</script>

<?php include 'includes/footer.php'; ?>
