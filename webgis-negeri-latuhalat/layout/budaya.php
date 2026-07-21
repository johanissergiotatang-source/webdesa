<?php
$page_title = "Budaya Adat & Sasi";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Warisan Budaya & Kearifan Sasi
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Menghormati dan menjaga adat leluhur pela-gandong, tradisi upacara Cuci Negeri tahunan, serta kearifan lokal konservasi Sasi Laut.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    
    <!-- Tradisi 1: Cuci Negeri -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-8 sm:p-10">
        <div class="lg:col-span-5 h-64 lg:h-80 rounded-2xl overflow-hidden shadow-md">
            <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&q=80&w=600" alt="Tradisi Cuci Negeri" class="w-full h-full object-cover">
        </div>
        <div class="lg:col-span-7 space-y-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                <i data-lucide="award" class="w-3.5 h-3.5 mr-1 text-brand-gold"></i> Tradisi Sakral Tahunan
            </span>
            <h2 class="text-2xl font-extrabold text-slate-800 font-display">Upacara Adat Cuci Negeri</h2>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Pembersihan Diri Lahir Batin & Rasa Syukur</p>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                Upacara adat <strong>"Cuci Negeri"</strong> merupakan ritual tahunan khas Negeri Latuhalat yang dihelat pada pertengahan bulan Desember. Seluruh warga adat berkumpul bersama, saling memaafkan, membersihkan rumah pusaka (Baileo), membersihkan rumah ibadah, serta memanjatkan rasa syukur atas perlindungan alam dan leluhur sepanjang tahun. Kegiatan ini diiringi tabuhan tifa tradisional Maluku, nyanyian tanah, dan tarian cakalele yang khidmat.
            </p>
        </div>
    </div>

    <!-- Tradisi 2: Sasi Laut -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-8 sm:p-10">
        <div class="lg:col-span-7 space-y-4 order-2 lg:order-1">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                <i data-lucide="shield" class="w-3.5 h-3.5 mr-1 text-emerald-500"></i> Konservasi Ekologi Tradisional
            </span>
            <h2 class="text-2xl font-extrabold text-slate-800 font-display">Kearifan Lokal Sasi Laut & Darat</h2>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Hukum Perlindungan Kelestarian Hasil Bumi & Biota Laut</p>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                <strong>Sasi</strong> adalah hukum adat larangan pemanfaatan hasil alam tertentu (seperti Lola, Teripang, Ikan Kerapu, Kelapa, dll.) dalam kurun waktu tertentu di kawasan ulayat Negeri Latuhalat. Kewang Adat (penjaga adat hutan dan laut) mengawasi batas wilayah sasi. Pelarangan ditandai dengan pemasangan janur kuning pada patok adat. Ketika sasi dibuka (Buka Sasi), barulah nelayan dan warga memanen hasil dengan tertib. Hal ini menjamin biota laut dapat berkembang biak dengan bebas tanpa terancam punah.
            </p>
        </div>
        <div class="lg:col-span-5 h-64 lg:h-80 rounded-2xl overflow-hidden shadow-md order-1 lg:order-2">
            <img src="https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600" alt="Sasi Laut" class="w-full h-full object-cover">
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
