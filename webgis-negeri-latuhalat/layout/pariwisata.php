<?php
$page_title = "Destinasi Wisata";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data wisata
try {
    $stmt = $pdo->query("SELECT * FROM wisata ORDER BY nama ASC");
    $wisata_items = $stmt->fetchAll();

    // Sediakan fallback jika kosong
    if (empty($wisata_items)) {
        $wisata_items = [
            [
                'id' => 1,
                'nama' => 'Wisata Pantai Namalatu',
                'lokasi' => 'Dusun Namalatu, Negeri Latuhalat, Ambon',
                'tiketMasuk' => 'Rp 5.000 / orang',
                'deskripsi' => 'Pantai berpasir putih berpadu dengan jajaran batu karang alami yang megah. Airnya sejernih kristal, menjadikannya lokasi sempurna untuk snorkeling, bersantai di bawah pohon kelapa, atau menyaksikan matahari terbit yang elok.',
                'foto' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=600',
                'latitude' => -3.7711,
                'longitude' => 128.1256
            ],
            [
                'id' => 2,
                'nama' => 'Tebing Pintu Kota',
                'lokasi' => 'Dusun Seilale, Negeri Latuhalat, Ambon',
                'tiketMasuk' => 'Rp 5.000 / orang',
                'deskripsi' => 'Tebing batu karang raksasa di tepi samudera dengan lubang besar alami di tengahnya menyerupai gerbang kota yang megah. Destinasi eksotis untuk berfoto ria, menikmati desiran ombak besar Banda, serta berkemah.',
                'foto' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600',
                'latitude' => -3.7635,
                'longitude' => 128.1098
            ]
        ];
    }

} catch (PDOException $e) {
    $wisata_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Eksotika Pariwisata Bahari
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Menyingkap pesona alam maritim Latuhalat, tebing karang ikonik Pintu Kota, keindahan bawah laut terumbu karang Namalatu, serta kenyamanan pantai teduh.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <?php foreach ($wisata_items as $item): ?>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden flex flex-col md:flex-row transition-transform hover:-translate-y-1">
                
                <!-- Foto Wisata -->
                <div class="md:w-5/12 h-64 md:h-auto relative bg-slate-100">
                    <img src="<?php echo h($item['foto'] ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=300'); ?>" 
                         alt="<?php echo h($item['nama']); ?>" 
                         class="w-full h-full object-cover">
                    <span class="absolute top-4 left-4 bg-brand-gold text-brand-dark px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider shadow-md">
                        Spot Ikonik
                    </span>
                </div>

                <!-- Detail Konten -->
                <div class="md:w-7/12 p-8 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="space-y-1">
                            <h3 class="font-extrabold text-slate-800 text-lg sm:text-xl tracking-tight leading-tight">
                                <?php echo h($item['nama']); ?>
                            </h3>
                            <p class="text-xs text-slate-400 font-semibold flex items-center">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 mr-1 shrink-0"></i>
                                <?php echo h($item['lokasi']); ?>
                            </p>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            <?php echo h($item['deskripsi']); ?>
                        </p>
                    </div>

                    <div class="border-t border-slate-50 pt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs">
                        <div class="space-y-0.5">
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Tiket Masuk</span>
                            <span class="font-extrabold text-slate-800"><?php echo h($item['tiketMasuk'] ?? $item['tiket_masuk'] ?? 'Rp 5.000'); ?></span>
                        </div>
                        <?php if ($item['latitude'] && $item['longitude']): ?>
                            <a href="webgis.php?lat=<?php echo $item['latitude']; ?>&lng=<?php echo $item['longitude']; ?>" 
                               class="inline-flex items-center space-x-1.5 bg-brand-dark hover:bg-brand-medium text-white px-4 py-2.5 rounded-xl font-bold transition-all shadow-md">
                                <i data-lucide="map" class="w-3.5 h-3.5 text-brand-gold"></i>
                                <span>Petakan Lokasi</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
