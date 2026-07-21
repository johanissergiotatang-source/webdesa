<?php
$page_title = "Galeri Video";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data video
try {
    $stmt = $pdo->query("SELECT * FROM video ORDER BY id DESC");
    $video_items = $stmt->fetchAll();

    // Fallback jika kosong
    if (empty($video_items)) {
        $video_items = [
            [
                'id' => 1,
                'judul' => 'Pesona Alam Wisata & Budaya Adat Negeri Latuhalat',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
            ],
            [
                'id' => 2,
                'judul' => 'Dokumentasi Ritual Upacara Adat Cuci Negeri Latuhalat',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
            ]
        ];
    }

} catch (PDOException $e) {
    $video_items = [];
}

// Fungsi pembantu mengekstrak YouTube ID
function getYoutubeId($url) {
    $video_id = '';
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        $video_id = $match[1];
    }
    return $video_id ?: 'dQw4w9WgXcQ';
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Galeri Video Informasi
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Kumpulan kompilasi video panorama pariwisata, cuplikan berita liputan stasiun TV, dan siaran langsung kegiatan adat di Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <?php foreach ($video_items as $item): ?>
            <?php
                $file_path = $item['file_path'] ?? '';
                $yt_source = $item['url'] ?? $item['youtubeId'] ?? '';
                $yt_id = $yt_source ? getYoutubeId($yt_source) : '';
            ?>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden flex flex-col justify-between hover:scale-[1.01] transition-transform">
                <!-- Frame Video Responsive -->
                <div class="relative aspect-video bg-slate-900">
                    <?php if (!empty($file_path)): ?>
                        <video src="<?php echo BASE_URL . 'uploads/video/' . h($file_path); ?>"
                               class="absolute inset-0 w-full h-full object-cover"
                               controls preload="metadata"></video>
                    <?php elseif (!empty($yt_id)): ?>
                        <iframe src="https://www.youtube.com/embed/<?php echo $yt_id; ?>"
                                class="absolute inset-0 w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    <?php else: ?>
                        <div class="absolute inset-0 flex items-center justify-center text-slate-400 text-xs">Video belum tersedia</div>
                    <?php endif; ?>
                </div>

                <!-- Judul Video -->
                <div class="p-6">
                    <h4 class="font-extrabold text-slate-800 text-sm sm:text-base leading-snug">
                        <?php echo h($item['judul']); ?>
                    </h4>
                    <?php if (!empty($item['deskripsi'])): ?>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed"><?php echo h($item['deskripsi']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
