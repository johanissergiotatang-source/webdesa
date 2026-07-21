<?php
$page_title = "Profil & Sejarah";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Profil & Sejarah Desa
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Mengenal lebih dekat asal-usul, sejarah, falsafah adat, serta Visi & Misi pembangunan masa depan Pemerintah Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Main Content (8/12) -->
        <div class="lg:col-span-8 space-y-12">
            
            <!-- Sejarah Singkat -->
            <section class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-xl space-y-6">
                <h2 class="text-2xl font-extrabold text-slate-800 font-display border-b-4 border-brand-gold pb-2.5 self-start flex items-center">
                    <i data-lucide="history" class="w-6 h-6 mr-2.5 text-brand-blue"></i> Asal-Usul & Sejarah Negeri
                </h2>
                
                <div class="relative h-64 sm:h-80 rounded-2xl overflow-hidden shadow-md">
                    <img src="https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=800" alt="Pantai Namalatu" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-xs font-semibold text-white/90">Pesisir Pantai Latuhalat - Ambon</span>
                </div>

                <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
                    <p>
                        <strong>Negeri Latuhalat</strong> merupakan salah satu negeri adat (desa adat) tertua yang terletak di jazirah Leihitu selatan, Kecamatan Nusaniwe, Kota Ambon, Maluku. Nama "Latuhalat" secara etimologis berasal dari dua suku kata bahasa tanah lokal asli, yaitu <strong>"Latu"</strong> yang berarti Raja atau Pemimpin, dan <strong>"Halat"</strong> yang berarti Selat atau Angin Barat/Perbatasan. Dengan demikian, Latuhalat dapat diartikan sebagai <em>"Penguasa Perbatasan/Selat"</em>.
                    </p>
                    <p>
                        Sejak zaman kolonial Belanda hingga kemerdekaan, masyarakat Latuhalat tetap memegang teguh pranata adat aslinya. Kepemimpinan negeri dipimpin oleh seorang Raja yang berasal dari garis keturunan (mata rumah) parentah adat. Dalam menjalankan roda pemerintahan adat, Raja didampingi oleh <strong>Saniri Negeri</strong> (Badan Perwakilan Adat) yang mewakili berbagai soa atau klan keluarga di dalam negeri.
                    </p>
                    <p>
                        Salah satu peninggalan budaya sejarah yang masih lestari hingga hari ini adalah ritual adat <strong>Cuci Negeri</strong>. Upacara pembersihan diri lahir batin seluruh warga negeri, rumah ibadah, serta fasilitas umum ini diselenggarakan setiap tahunnya sebagai bentuk rasa syukur dan permohonan perlindungan kepada Yang Maha Kuasa.
                    </p>
                </div>
            </section>

            <!-- Visi & Misi -->
            <section class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-xl space-y-8">
                <div class="space-y-4">
                    <h2 class="text-2xl font-extrabold text-slate-800 font-display border-b-4 border-brand-gold pb-2.5 flex items-center">
                        <i data-lucide="target" class="w-6 h-6 mr-2.5 text-brand-orange"></i> Visi & Misi Desa
                    </h2>
                    <p class="text-xs text-slate-400 font-medium">Rencana Strategis Pembangunan Negeri Latuhalat Jangka Menengah</p>
                </div>

                <!-- Visi -->
                <div class="bg-brand-dark/5 rounded-2xl p-6 border-l-4 border-brand-gold">
                    <span class="text-xs font-bold text-brand-dark uppercase tracking-wider block">VISI UTAMA</span>
                    <p class="text-lg sm:text-xl font-extrabold text-brand-dark mt-2 italic leading-relaxed">
                        "Terwujudnya Negeri Latuhalat yang Sejahtera, Mandiri, Transparan, Berkelanjutan, dan Teguh Menjunjung Nilai-Nilai Adat Budaya Maluku."
                    </p>
                </div>

                <!-- Misi -->
                <div class="space-y-4">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">MISI PEMBANGUNAN</span>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">1</div>
                            <h4 class="font-extrabold text-slate-800 text-sm">Tata Kelola Pemerintahan</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Mewujudkan pelayanan administrasi pemerintahan negeri yang cepat, transparan, berbasis teknologi informasi dan akuntabel.</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm">2</div>
                            <h4 class="font-extrabold text-slate-800 text-sm">Ekonomi & Maritim</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Mengembangkan potensi kelautan, perikanan tangkap modern, serta membina UMKM produk olahan sagu dan souvenir lokal.</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-sm">3</div>
                            <h4 class="font-extrabold text-slate-800 text-sm">Pariwisata Bahari</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Mengoptimalkan destinasi wisata Pantai Namalatu dan Tebing Pintu Kota berstandar nasional demi kesejahteraan warga sekitar.</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-sm">4</div>
                            <h4 class="font-extrabold text-slate-800 text-sm">Pelestarian Adat Budaya</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Melestarikan ritual tradisi tahunan Cuci Negeri, sistem kearifan lokal Sasi, tarian adat, serta mempererat tali persaudaraan pela-gandong.</p>
                        </div>
                    </div>
                </div>
            </section>

        </div>

        <!-- Sidebar Info (4/12) -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Identitas Negeri -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xl space-y-5">
                <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center">
                    <i data-lucide="info" class="w-4 h-4 mr-2 text-brand-blue"></i> Identitas Negeri
                </h3>
                <table class="w-full text-xs text-slate-600 space-y-2">
                    <tbody>
                        <tr class="border-b border-slate-50">
                            <td class="py-2.5 font-bold text-slate-400 uppercase w-1/3">Nama Negeri</td>
                            <td class="py-2.5 text-slate-800 font-extrabold text-right">Latuhalat (Lahat)</td>
                        </tr>
                        <tr class="border-b border-slate-50">
                            <td class="py-2.5 font-bold text-slate-400 uppercase">Kecamatan</td>
                            <td class="py-2.5 text-slate-800 font-bold text-right">Nusaniwe</td>
                        </tr>
                        <tr class="border-b border-slate-50">
                            <td class="py-2.5 font-bold text-slate-400 uppercase">Kota</td>
                            <td class="py-2.5 text-slate-800 font-bold text-right">Ambon</td>
                        </tr>
                        <tr class="border-b border-slate-50">
                            <td class="py-2.5 font-bold text-slate-400 uppercase">Provinsi</td>
                            <td class="py-2.5 text-slate-800 font-bold text-right">Maluku</td>
                        </tr>
                        <tr class="border-b border-slate-50">
                            <td class="py-2.5 font-bold text-slate-400 uppercase">Kode Pos</td>
                            <td class="py-2.5 text-slate-800 font-mono text-right">97118</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 font-bold text-slate-400 uppercase">Falsafah Hidup</td>
                            <td class="py-2.5 text-slate-600 italic text-right text-[11px] leading-relaxed">"Satu Hati, Satu Gandong, Menjaga Negeri"</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Batas Geografis -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xl space-y-4">
                <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center">
                    <i data-lucide="map" class="w-4 h-4 mr-2 text-brand-teal"></i> Batas Geografis
                </h3>
                <div class="space-y-3.5 text-xs text-slate-600">
                    <div class="flex justify-between items-start border-b border-slate-50 pb-2">
                        <span class="font-bold text-slate-400 uppercase w-20 shrink-0">Utara</span>
                        <span class="text-slate-800 font-semibold text-right">Dusun Airlouw / Perbukitan Nusaniwe</span>
                    </div>
                    <div class="flex justify-between items-start border-b border-slate-50 pb-2">
                        <span class="font-bold text-slate-400 uppercase w-20 shrink-0">Selatan</span>
                        <span class="text-slate-800 font-semibold text-right">Laut Banda (Samudra Hindia)</span>
                    </div>
                    <div class="flex justify-between items-start border-b border-slate-50 pb-2">
                        <span class="font-bold text-slate-400 uppercase w-20 shrink-0">Timur</span>
                        <span class="text-slate-800 font-semibold text-right">Dusun Santai / Tanjung Latuhalat</span>
                    </div>
                    <div class="flex justify-between items-start pb-2">
                        <span class="font-bold text-slate-400 uppercase w-20 shrink-0">Barat</span>
                        <span class="text-slate-800 font-semibold text-right">Dusun Seilale / Selat Nusaniwe</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
