<?php
$page_title = "UMKM Latuhalat";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data UMKM dari database
try {
    $stmt = $pdo->query("SELECT * FROM umkm ORDER BY nama ASC");
    $umkm_items = $stmt->fetchAll();

    // Sediakan fallback jika kosong
    if (empty($umkm_items)) {
        $umkm_items = [
            [
                'id' => 1,
                'nama' => 'Sagu Tumbu Tradisional Mama Sarah',
                'namaPemilik' => 'Sarah Salhuteru',
                'produkUtama' => 'Sagu Tumbu Gula Merah & Kenari',
                'kontak' => '081234567891',
                'foto' => 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&q=80&w=300',
                'latitude' => -3.7665,
                'longitude' => 128.1215
            ],
            [
                'id' => 2,
                'nama' => 'Souvenir Kerang Laut Namalatu',
                'namaPemilik' => 'George Lekatompessy',
                'produkUtama' => 'Kerajinan Cangkang Kerang & Bingkai Foto Unik',
                'kontak' => '081234567892',
                'foto' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&q=80&w=300',
                'latitude' => -3.7715,
                'longitude' => 128.1265
            ]
        ];
    }

} catch (PDOException $e) {
    $umkm_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            UMKM & Produk Kreatif Rakyat
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Dukung perekonomian lokal dengan menjelajahi aneka kuliner olahan Sagu Tumbu, kerajinan kerang Namalatu, serta jajanan khas warga Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-md mb-10 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="font-extrabold text-slate-800 text-sm">Eksplorasi Produk Lokal</h3>
            <p class="text-[11px] text-slate-400">Gunakan kolom pencarian untuk menemukan produk industri rumah tangga warga</p>
        </div>
        <div class="relative w-full sm:w-80">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
            </span>
            <input type="text" id="umkmSearch" placeholder="Cari nama toko atau produk..." 
                   class="w-full pl-9 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
        </div>
    </div>

    <!-- UMKM Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="umkmGrid">
        <?php foreach ($umkm_items as $item): ?>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden flex flex-col justify-between transition-transform hover:-translate-y-1 umkm-card"
                 data-nama="<?php echo h(strtolower($item['nama'])); ?>"
                 data-produk="<?php echo h(strtolower($item['produkUtama'])); ?>">
                <div>
                    <!-- Foto Toko -->
                    <div class="relative h-48 bg-slate-100">
                        <img src="<?php echo h($item['foto'] ?: 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&q=80&w=300'); ?>" 
                             alt="<?php echo h($item['nama']); ?>" 
                             class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 bg-brand-teal text-white px-2.5 py-1 rounded-md text-[9px] font-bold uppercase tracking-wider shadow">
                            Mitra Binaan Desa
                        </span>
                    </div>

                    <!-- Detail UMKM -->
                    <div class="p-6 space-y-4">
                        <div class="space-y-1">
                            <h3 class="font-extrabold text-slate-800 text-base tracking-tight leading-snug">
                                <?php echo h($item['nama']); ?>
                            </h3>
                            <p class="text-[11px] text-slate-400 font-bold uppercase">
                                Pemilik: <?php echo h($item['namaPemilik'] ?? $item['nama_pemilik'] ?? 'Warga Latuhalat'); ?>
                            </p>
                        </div>
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="text-[9px] font-bold uppercase text-brand-teal tracking-wider block">Produk Utama</span>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5"><?php echo h($item['produkUtama']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Kontak & Maps Footer -->
                <div class="p-6 border-t border-slate-50 flex items-center justify-between gap-3 text-xs">
                    <!-- Tombol WA -->
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $item['kontak']); ?>" 
                       target="_blank" 
                       class="flex-1 inline-flex items-center justify-center space-x-1.5 bg-brand-teal hover:bg-brand-teal/90 text-white px-3 py-2.5 rounded-xl font-bold transition-all shadow-md">
                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                        <span>Hubungi Toko</span>
                    </a>
                    
                    <!-- Tombol Maps -->
                    <?php if ($item['latitude'] && $item['longitude']): ?>
                        <a href="webgis.php?lat=<?php echo $item['latitude']; ?>&lng=<?php echo $item['longitude']; ?>" 
                           class="inline-flex items-center justify-center bg-brand-dark hover:bg-brand-medium text-white px-3.5 py-2.5 rounded-xl font-bold transition-all border border-brand-dark">
                            <i data-lucide="map" class="w-3.5 h-3.5 text-brand-gold"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('umkmSearch');
    const cards = document.querySelectorAll('.umkm-card');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            cards.forEach(card => {
                const nama = card.getAttribute('data-nama');
                const produk = card.getAttribute('data-produk');
                if (nama.includes(query) || produk.includes(query)) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
