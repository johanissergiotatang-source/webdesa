<?php
$page_title = "Pengumuman Resmi";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil pengumuman
try {
    $stmt = $pdo->query("SELECT * FROM pengumuman ORDER BY tanggal DESC");
    $pengumuman_items = $stmt->fetchAll();

} catch (PDOException $e) {
    $pengumuman_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Pengumuman & Maklumat
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Papan maklumat resmi pemerintah, himbauan adat, jadwal kerja bakti, serta pengumuman penting bagi warga Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-4xl mx-auto space-y-8">
        <?php if (empty($pengumuman_items)): ?>
            <div class="text-center py-12 text-slate-400 italic bg-white rounded-3xl border border-slate-100 shadow-sm">
                Tidak ada maklumat atau pengumuman aktif saat ini.
            </div>
        <?php else: ?>
            <?php foreach ($pengumuman_items as $item): ?>
                <div class="bg-white rounded-3xl border border-slate-100 shadow-lg p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-start gap-6 transition-transform hover:-translate-y-1">
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center space-x-2 text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-brand-orange/10 text-brand-orange font-bold mr-1">OFFICIAL</span>
                            <span><?php echo h(date('d M Y', strtotime($item['tanggal']))); ?></span>
                            <span>•</span>
                            <span>Oleh: <?php echo h(($item['penulis'] ?? 'Saniri Negeri')); ?></span>
                        </div>
                        <h3 class="font-extrabold text-slate-800 text-base sm:text-lg tracking-tight leading-snug">
                            <?php echo h($item['judul']); ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-2">
                            <?php echo h(strip_tags($item['konten'] ?? $item['isi'] ?? '')); ?>
                        </p>
                    </div>

                    <div class="shrink-0 pt-1.5">
                        <button onclick="openAnnounceModal(<?php echo h($item['id']); ?>)" 
                                class="inline-flex items-center space-x-1.5 bg-brand-dark hover:bg-brand-medium text-white px-4 py-2.5 rounded-xl font-bold text-xs transition-all shadow cursor-pointer">
                            <span>Baca Maklumat</span>
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-brand-gold"></i>
                        </button>
                    </div>
                </div>

                <!-- Modal Dialog Pengumuman -->
                <div id="modalAnnounce-<?php echo $item['id']; ?>" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[80vh] overflow-y-auto shadow-2xl relative">
                        <button onclick="closeAnnounceModal(<?php echo $item['id']; ?>)" class="absolute top-4 right-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full p-2 focus:outline-none cursor-pointer z-10">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                        <div class="p-8 sm:p-10 space-y-6">
                            <div class="border-b border-slate-100 pb-4 space-y-2">
                                <div class="flex items-center space-x-2 text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                    <span class="px-2 py-0.5 rounded bg-brand-orange/10 text-brand-orange font-bold">Pengumuman</span>
                                    <span><?php echo h(date('d M Y', strtotime($item['tanggal']))); ?></span>
                                    <span>•</span>
                                    <span>Oleh: <?php echo h(($item['penulis'] ?? 'Saniri Negeri')); ?></span>
                                </div>
                                <h3 class="font-black text-slate-900 text-lg sm:text-2xl leading-tight font-display"><?php echo h($item['judul']); ?></h3>
                            </div>
                            <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-4 whitespace-pre-line">
                                <?php echo h($item['konten'] ?? $item['isi'] ?? ''); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function openAnnounceModal(id) {
    const m = document.getElementById('modalAnnounce-' + id);
    if (m) {
        m.classList.remove('hidden');
        m.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}
function closeAnnounceModal(id) {
    const m = document.getElementById('modalAnnounce-' + id);
    if (m) {
        m.classList.remove('flex');
        m.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
