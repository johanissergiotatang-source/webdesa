<?php
$page_title = "Potensi Desa";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil potensi desa dari database
try {
    $stmt = $pdo->query("SELECT * FROM potensi ORDER BY sektor ASC, nama ASC");
    $potensi_items = $stmt->fetchAll();

    // Sediakan fallback jika kosong
    if (empty($potensi_items)) {
        $potensi_items = [
            [
                'id' => 1,
                'sektor' => 'Perikanan & Kelautan',
                'nama' => 'Tuna Sirip Kuning & Perikanan Tangkap',
                'deskripsi' => 'Sebagai wilayah pesisir yang menghadap langsung ke Laut Banda, potensi perikanan tangkap tuna, cakalang, dan ikan kembung sangat melimpah ruah dan dipanen harian oleh nelayan Latuhalat.',
                'foto' => 'https://images.unsplash.com/photo-1534482421-64566f976cfa?auto=format&fit=crop&q=80&w=600'
            ],
            [
                'id' => 2,
                'sektor' => 'Pertanian & Perkebunan',
                'nama' => 'Rempah Cengkeh & Pala Maluku',
                'deskripsi' => 'Daerah perbukitan Latuhalat ditumbuhi perkebunan rakyat cengkeh dan pala berkualitas tinggi yang dikelola secara komunal dan turun-temurun sejak ratusan tahun lalu.',
                'foto' => 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&q=80&w=600'
            ],
            [
                'id' => 3,
                'sektor' => 'Pariwisata',
                'nama' => 'Terumbu Karang & Wisata Selam',
                'deskripsi' => 'Keindahan panorama bawah laut di sepanjang tebing dan selat Pantai Namalatu menawarkan keanekaragaman hayati laut yang sangat digemari oleh penyelam domestik maupun mancanegara.',
                'foto' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600'
            ]
        ];
    }

} catch (PDOException $e) {
    $potensi_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Potensi Unggulan Negeri
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Menelusuri aneka kekayaan alam, sektor perikanan maritim, rempah-rempah Maluku, dan komoditas unggulan Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($potensi_items as $item): ?>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden flex flex-col justify-between transition-transform hover:-translate-y-1">
                <div>
                    <!-- Foto Potensi -->
                    <div class="relative h-48 bg-slate-100">
                        <img src="<?php echo h($item['foto'] ?: 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&q=80&w=300'); ?>" 
                             alt="<?php echo h($item['nama']); ?>" 
                             class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 bg-brand-dark/85 backdrop-blur-md text-brand-gold px-2.5 py-1 rounded-md text-[9px] font-bold uppercase tracking-wider">
                            <?php echo h($item['sektor']); ?>
                        </span>
                    </div>

                    <!-- Konten Potensi -->
                    <div class="p-6 space-y-3">
                        <h3 class="font-extrabold text-slate-800 text-base tracking-tight leading-snug">
                            <?php echo h($item['nama']); ?>
                        </h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <?php echo h($item['deskripsi']); ?>
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-3 border-t border-slate-50 flex items-center justify-between text-[11px] font-bold text-brand-blue">
                    <span>Sektor: <?php echo h($item['sektor']); ?></span>
                    <i data-lucide="leaf" class="w-4 h-4 text-emerald-500"></i>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
