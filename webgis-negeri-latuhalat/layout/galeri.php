<?php
$page_title = "Galeri Foto";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data galeri
try {
    $stmt = $pdo->query("SELECT * FROM galeri ORDER BY id DESC");
    $galeri_items = $stmt->fetchAll();

    // Fallback jika kosong
    if (empty($galeri_items)) {
        $galeri_items = [
            [
                'id' => 1,
                'judul' => 'Keindahan Selat & Pesisir Pantai Namalatu',
                'foto' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800'
            ],
            [
                'id' => 2,
                'judul' => 'Tebing Pintu Kota & Samudra Hindia Banda',
                'foto' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=800'
            ],
            [
                'id' => 3,
                'judul' => 'Kemeriahan Festival & Tarian Adat Maluku',
                'foto' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&q=80&w=800'
            ]
        ];
    }

} catch (PDOException $e) {
    $galeri_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Galeri Foto Dokumentasi
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Kilas balik visual dari dinamika pembangunan, keindahan bentang alam, kehidupan nelayan pesisir, serta sakralnya ritual adat di Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($galeri_items as $item): ?>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden group cursor-pointer" 
                 onclick="openGalleryModal('<?php echo h($item['foto']); ?>', '<?php echo h(addslashes($item['judul'])); ?>')">
                <!-- Frame Foto -->
                <div class="relative h-64 bg-slate-100 overflow-hidden">
                    <img src="<?php echo h($item['foto']); ?>" 
                         alt="<?php echo h($item['judul']); ?>" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-5">
                        <span class="text-xs font-bold text-white flex items-center">
                            <i data-lucide="zoom-in" class="w-4 h-4 mr-1.5 text-brand-gold animate-pulse"></i>
                            Perbesar Gambar
                        </span>
                    </div>
                </div>

                <!-- Judul Foto -->
                <div class="p-5">
                    <h4 class="font-bold text-slate-800 text-xs sm:text-sm tracking-tight leading-snug truncate">
                        <?php echo h($item['judul']); ?>
                    </h4>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Lightbox Modal -->
<div id="galleryLightbox" class="fixed inset-0 bg-slate-900/95 backdrop-blur-md z-50 hidden items-center justify-center p-4" onclick="closeGalleryModal()">
    <button class="absolute top-4 right-4 bg-white/10 hover:bg-white/20 text-white rounded-full p-2.5 focus:outline-none cursor-pointer">
        <i data-lucide="x" class="w-6 h-6"></i>
    </button>
    <div class="max-w-4xl w-full flex flex-col items-center space-y-4" onclick="event.stopPropagation()">
        <img id="lightboxImage" src="" class="max-h-[75vh] object-contain rounded-2xl shadow-2xl border-2 border-white/10">
        <p id="lightboxCaption" class="text-white font-bold text-xs sm:text-sm text-center px-4 max-w-2xl leading-normal"></p>
    </div>
</div>

<script>
function openGalleryModal(src, title) {
    const box = document.getElementById('galleryLightbox');
    const img = document.getElementById('lightboxImage');
    const cap = document.getElementById('lightboxCaption');
    
    if (box && img && cap) {
        img.src = src;
        cap.textContent = title;
        box.classList.remove('hidden');
        box.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}
function closeGalleryModal() {
    const box = document.getElementById('galleryLightbox');
    if (box) {
        box.classList.remove('flex');
        box.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
