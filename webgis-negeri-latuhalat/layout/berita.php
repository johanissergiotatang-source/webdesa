<?php
$page_title = "Kabar & Berita";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil berita terbaru
try {
    $stmt = $pdo->query("SELECT * FROM berita ORDER BY tanggal DESC");
    $berita_items = $stmt->fetchAll();

} catch (PDOException $e) {
    $berita_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Kabar & Warta Negeri
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Berita terhangat, kabar pembangunan sarana, rilis pers kegiatan Raja, serta info perkembangan Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (empty($berita_items)): ?>
            <div class="col-span-3 text-center py-12 text-slate-400 italic bg-white rounded-3xl border border-slate-100 shadow-sm">
                Belum ada postingan kabar/berita saat ini.
            </div>
        <?php else: ?>
            <?php foreach ($berita_items as $item): ?>
                <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden flex flex-col justify-between transition-transform hover:-translate-y-1">
                    <div>
                        <!-- Foto Berita -->
                        <div class="relative h-48 bg-slate-100">
                            <img src="<?php echo h($item['foto'] ?: 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=300'); ?>" 
                                 alt="<?php echo h($item['judul']); ?>" 
                                 class="w-full h-full object-cover">
                            <?php if (!empty($item['kategori'])): ?>
                                <span class="absolute top-3 left-3 bg-brand-gold text-brand-dark px-2.5 py-1 rounded-md text-[9px] font-bold uppercase tracking-wider shadow">
                                    <?php echo h($item['kategori']); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Konten Berita -->
                        <div class="p-6 space-y-3">
                            <div class="flex items-center space-x-2 text-[10px] text-slate-400 font-bold">
                                <span><?php echo h(date('d M Y', strtotime($item['tanggal']))); ?></span>
                                <span>•</span>
                                <span>Oleh: <?php echo h($item['penulis'] ?: 'Admin'); ?></span>
                            </div>
                            <h3 class="font-extrabold text-slate-800 text-sm sm:text-base tracking-tight leading-snug">
                                <?php echo h($item['judul']); ?>
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                <?php echo h(strip_tags($item['konten'] ?? $item['isi'] ?? '')); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Selengkapnya -->
                    <div class="p-6 pt-3 border-t border-slate-50 flex items-center justify-between text-xs">
                        <button onclick="openNewsModal(<?php echo h($item['id']); ?>)" class="font-extrabold text-brand-blue hover:underline cursor-pointer">
                            Baca Selengkapnya
                        </button>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-brand-blue"></i>
                    </div>
                </div>

                <!-- Modal Dialog Berita (Sederhana & Elegan) -->
                <div id="modalNews-<?php echo $item['id']; ?>" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl relative">
                        <button onclick="closeNewsModal(<?php echo $item['id']; ?>)" class="absolute top-4 right-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full p-2 focus:outline-none cursor-pointer z-10">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                        <div class="p-6 sm:p-8 space-y-6">
                            <div class="relative h-64 sm:h-80 rounded-2xl overflow-hidden bg-slate-100">
                                <img src="<?php echo h($item['foto'] ?: 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=600'); ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center space-x-2 text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                    <span><?php echo h(date('d M Y', strtotime($item['tanggal']))); ?></span>
                                    <span>•</span>
                                    <span>Oleh: <?php echo h($item['penulis'] ?: 'Admin'); ?></span>
                                    <?php if (!empty($item['kategori'])): ?>
                                        <span>•</span>
                                        <span class="text-brand-orange"><?php echo h($item['kategori']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="font-black text-slate-900 text-lg sm:text-2xl leading-tight font-display"><?php echo h($item['judul']); ?></h3>
                                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-4 whitespace-pre-line">
                                    <?php echo h($item['konten'] ?? $item['isi'] ?? ''); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function openNewsModal(id) {
    const m = document.getElementById('modalNews-' + id);
    if (m) {
        m.classList.remove('hidden');
        m.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}
function closeNewsModal(id) {
    const m = document.getElementById('modalNews-' + id);
    if (m) {
        m.classList.remove('flex');
        m.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
