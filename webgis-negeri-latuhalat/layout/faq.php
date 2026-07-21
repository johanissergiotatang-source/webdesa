<?php
$page_title = "FAQ - Pertanyaan Umum";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil FAQ
try {
    $stmt = $pdo->query("SELECT * FROM faq ORDER BY id ASC");
    $faq_items = $stmt->fetchAll();

    // Fallback jika kosong
    if (empty($faq_items)) {
        $faq_items = [
            [
                'id' => 1,
                'pertanyaan' => 'Bagaimana cara mendaftarkan diri menjadi penduduk Negeri Latuhalat?',
                'jawaban' => 'Silakan bawa surat pindah resmi dari desa/kelurahan asal, fotokopi Kartu Keluarga (KK), fotokopi KTP, serta pas foto terbaru ke Kantor Sekretariat Negeri Latuhalat pada jam kerja (Senin - Jumat, 09:00 - 15:00 WIT) untuk diproses oleh Kepala Urusan Pemerintahan.'
            ],
            [
                'id' => 2,
                'pertanyaan' => 'Apakah wisatawan boleh melakukan snorkeling atau diving bebas di kawasan Pantai Namalatu?',
                'jawaban' => 'Boleh sekali! Seluruh penyelam dan wisatawan dipersilakan berenang menikmati terumbu karang. Namun, harap menaati aturan konservasi sasi adat adat setempat dengan tidak mematahkan terumbu karang, tidak membuang sampah plastik, serta tidak mengambil biota laut dilindungi seperti kima raksasa atau kerang lola.'
            ]
        ];
    }

} catch (PDOException $e) {
    $faq_items = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Pusat Informasi & Tanya Jawab (FAQ)
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Menemukan jawaban atas aneka pertanyaan seputar birokrasi surat kependudukan, jam pelayanan kantor negeri, serta aturan adat istiadat di Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl mx-auto space-y-4">
        <?php foreach ($faq_items as $index => $item): ?>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-md overflow-hidden transition-all duration-300">
                <!-- Header Tanya -->
                <button onclick="toggleFaqAccordion(<?php echo $index; ?>)" 
                        class="w-full text-left p-6 flex justify-between items-center gap-4 hover:bg-slate-50/50 focus:outline-none cursor-pointer">
                    <span class="font-extrabold text-slate-800 text-sm sm:text-base leading-snug">
                        <?php echo h($item['pertanyaan']); ?>
                    </span>
                    <span class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0 border border-slate-100 transition-transform duration-300" id="faqIcon-<?php echo $index; ?>">
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500"></i>
                    </span>
                </button>

                <!-- Panel Jawab -->
                <div id="faqPanel-<?php echo $index; ?>" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="p-6 pt-0 text-xs sm:text-sm text-slate-500 leading-relaxed border-t border-slate-50 whitespace-pre-line">
                        <?php echo h($item['jawaban']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function toggleFaqAccordion(index) {
    const panel = document.getElementById('faqPanel-' + index);
    const icon = document.getElementById('faqIcon-' + index);
    
    if (panel && icon) {
        if (panel.style.maxHeight === '' || panel.style.maxHeight === '0px') {
            // Tutup semua panel lainnya untuk kerapihan
            document.querySelectorAll('[id^="faqPanel-"]').forEach((p, idx) => {
                p.style.maxHeight = '0px';
                const ic = document.getElementById('faqIcon-' + idx);
                if (ic) ic.style.transform = 'rotate(0deg)';
            });

            // Buka panel aktif
            panel.style.maxHeight = panel.scrollHeight + 'px';
            icon.style.transform = 'rotate(180deg)';
        } else {
            panel.style.maxHeight = '0px';
            icon.style.transform = 'rotate(0deg)';
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>
