<?php
$page_title = "Agenda Kegiatan";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil agenda
try {
    $stmt = $pdo->query("SELECT * FROM agenda ORDER BY tanggal ASC");
    $agenda_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $agenda_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Agenda & Kegiatan Negeri
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Kalender kegiatan sosial, rapat Saniri Negeri, festival budaya tahunan, posyandu berkala, serta gotong royong warga Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl mx-auto space-y-8 relative before:absolute before:inset-y-0 before:left-6 sm:before:left-1/2 before:w-1 before:bg-slate-100">
        <?php if (empty($agenda_items)): ?>
            <div class="text-center py-12 text-slate-400 italic bg-white rounded-3xl border border-slate-100 shadow-sm w-full relative z-10">
                Belum ada jadwal agenda terdekat saat ini.
            </div>
        <?php else: ?>
            <?php foreach ($agenda_items as $index => $item): ?>
                <?php
                $is_even = ($index % 2 === 0);
                $tanggal_raw = $item['tanggal'] ?? null;
                $date_parsed = $tanggal_raw ? strtotime($tanggal_raw) : false;
                $day = $date_parsed ? date('d', $date_parsed) : '--';
                $month = $date_parsed ? date('M', $date_parsed) : '---';

                // Fallback aman untuk kolom yang mungkin tidak ada / NULL
                $waktu      = $item['waktu']      ?? '';
                $judul      = $item['judul']      ?? '(Tanpa Judul)';
                $keterangan = $item['keterangan'] ?? '';
                // Beberapa skema DB memakai nama kolom berbeda: tempat / lokasi / alamat
                $tempat     = $item['tempat']     ?? ($item['lokasi'] ?? ($item['alamat'] ?? '-'));
                ?>
                <div class="flex flex-col sm:flex-row items-stretch gap-6 relative z-10 <?php echo $is_even ? 'sm:flex-row' : 'sm:flex-row-reverse'; ?>">
                    <!-- Card Konten -->
                    <div class="w-full sm:w-1/2">
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-6 sm:p-8 space-y-4 relative hover:scale-[1.01] transition-transform">
                            <div class="flex items-center space-x-1.5 text-[10px] text-brand-orange font-bold uppercase tracking-wider">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                <span><?php echo h($waktu !== '' ? $waktu : '09:00 WIT - Selesai'); ?></span>
                            </div>

                            <div class="space-y-1.5">
                                <h3 class="font-extrabold text-slate-800 text-sm sm:text-base leading-snug"><?php echo h($judul); ?></h3>
                                <p class="text-xs text-slate-500 leading-relaxed"><?php echo h($keterangan); ?></p>
                            </div>

                            <div class="border-t border-slate-50 pt-3 text-[11px] text-slate-400 font-bold flex items-center">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 mr-1.5 shrink-0"></i>
                                <span class="truncate">Tempat: <?php echo h($tempat); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Badge Tanggal Tengah -->
                    <div class="hidden sm:flex w-12 h-12 rounded-full bg-brand-dark border-4 border-white text-white items-center justify-center font-display flex-col shrink-0 self-center shadow-lg">
                        <span class="text-xs font-black leading-none"><?php echo $day; ?></span>
                        <span class="text-[8px] font-bold uppercase tracking-wider leading-none mt-0.5"><?php echo $month; ?></span>
                    </div>

                    <div class="hidden sm:block w-1/2"></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/section_agenda_calendar.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php include 'includes/footer.php'; ?>
