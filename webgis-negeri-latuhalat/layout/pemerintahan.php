<?php
$page_title = "Pemerintahan Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Sistem Pemerintahan Adat & Administratif
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Harmoni kepemimpinan adat tradisional Maluku dengan birokrasi modern Negara Kesatuan Republik Indonesia di Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    <!-- Deskripsi Pengantar -->
    <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-xl space-y-6 text-slate-600 text-sm sm:text-base leading-relaxed">
        <h2 class="font-extrabold text-slate-800 text-xl font-display border-b-2 border-brand-gold pb-3 self-start">Saniri Negeri & Tata Pamong Adat</h2>
        <p>
            Negeri Latuhalat menerapkan tata kelola kepemimpinan dualis yang harmonis. Kami menggabungkan administrasi desa modern sesuai Undang-Undang Desa Republik Indonesia dengan nilai-nilai, hukum adat, dan kebiasaan tradisional Maluku yang dilestarikan selama berabad-abad. 
        </p>
        <p>
            Kepala Pemerintah Negeri bergelar <strong>Raja (KPN)</strong> memimpin jalannya pembangunan, tata usaha, dan kemasyarakatan dengan dukungan penuh dari <strong>Saniri Negeri</strong> (Lembaga Musyawarah Adat) yang merepresentasikan tiap <em>Soa</em> atau rumpun marga keluarga adat pendiri negeri.
        </p>
    </div>

    <!-- Bagan Visual Hierarki Struktur Organisasi -->
    <div class="space-y-12">
        <div class="text-center space-y-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-gold/15 text-brand-orange border border-brand-gold/25">
                Struktur Kelembagaan Adat & Pemerintahan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 font-display">Bagan Tata Pamong Negeri</h2>
            <p class="text-xs sm:text-sm text-slate-400 max-w-lg mx-auto">Sinergi Kelembagaan Tradisional Adat Maluku dan Pemerintahan Modern NKRI</p>
        </div>

        <div class="space-y-10 max-w-5xl mx-auto">
            <!-- LEVEL 1: RAJA -->
            <div class="text-center">
                <div class="inline-block bg-brand-dark text-white p-6 rounded-2xl shadow-xl border-4 border-brand-gold max-w-md w-full transition-transform hover:scale-[1.02] text-left">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[8px] font-extrabold bg-brand-gold text-brand-dark uppercase tracking-wider mb-2">
                        Pucuk Pimpinan Adat & Pemerintahan
                    </span>
                    <h4 class="font-extrabold text-base sm:text-lg">Raja Negeri (Raja Negeri)</h4>
                    <p class="text-xs text-cyan-300 font-bold mt-1">Bpk. Audy Salhuteru, S.Sos</p>
                    <p class="text-[10px] text-slate-300 mt-2.5 italic leading-normal border-t border-white/10 pt-2.5">
                        Memegang amanah sebagai Kepala Pemerintah Negeri secara administratif sekaligus Pemimpin Adat bergelar Upu Latu Negeri Latuhalat.
                    </p>
                </div>
            </div>

            <!-- Penghubung -->
            <div class="flex justify-center -my-6">
                <div class="w-1.5 h-12 bg-slate-200"></div>
            </div>

            <!-- LEVEL 2: DEWAN PENASEHAT & SEKRETARIAT -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Saniri Negeri -->
                <div class="bg-slate-900 text-white p-5 rounded-2xl border border-amber-500/30 shadow-lg text-left space-y-3 transition-transform hover:scale-[1.01]">
                    <div class="flex items-center justify-between">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[8px] font-extrabold bg-amber-500/20 text-amber-300 uppercase tracking-wider">
                            Badan Legislatif Adat
                        </span>
                        <i data-lucide="landmark" class="w-5 h-5 text-amber-400"></i>
                    </div>
                    <h5 class="font-extrabold text-sm text-slate-100">Saniri Negeri Adat (Dewan Adat)</h5>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        Lembaga permusyawaratan adat tertinggi yang terdiri dari perwakilan soa-soa/marga pendiri Negeri Latuhalat. Berfungsi mengawasi jalannya kepemimpinan adat, menyelesaikan sengketa ulayat, serta mengesahkan peraturan negeri.
                    </p>
                    <div class="text-[10px] text-amber-300 border-t border-slate-800 pt-2.5 space-y-1 font-semibold">
                        <p>• Perwakilan Soa Salhuteru</p>
                        <p>• Perwakilan Soa Lekatompessy</p>
                        <p>• Perwakilan Soa Souhoka & Waas</p>
                    </div>
                </div>

                <!-- Sekretaris Negeri -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-lg text-left space-y-3 transition-transform hover:scale-[1.01]">
                    <div class="flex items-center justify-between">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[8px] font-extrabold bg-cyan-50 text-cyan-700 uppercase tracking-wider">
                            Administrator Utama
                        </span>
                        <i data-lucide="award" class="w-5 h-5 text-cyan-600"></i>
                    </div>
                    <h5 class="font-extrabold text-sm text-slate-900">Sekretaris Negeri (Sekdes)</h5>
                    <p class="text-xs text-slate-800 font-bold">Jeanne Lekatompessy, S.E</p>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Mengkoordinir tugas-tugas kesekretariatan, administrasi kependudukan, keuangan negeri, pengarsipan, penyusunan rancangan peraturan, serta mengawasi kinerja kepala urusan dan kepala seksi pelayanan.
                    </p>
                </div>
            </div>

            <!-- Penghubung -->
            <div class="flex justify-center -my-6">
                <div class="w-1.5 h-12 bg-slate-200"></div>
            </div>

            <!-- LEVEL 3: KEPALA SOA (KLAN KELUARGA ADAT) -->
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 p-6 rounded-3xl max-w-4xl mx-auto space-y-4">
                <div class="text-center">
                    <span class="inline-block px-3 py-1 rounded-full text-[9px] font-bold bg-amber-600 text-white uppercase tracking-wider mb-1.5">
                        Struktur Adat / Marga Leluhur
                    </span>
                    <h5 class="font-black text-slate-900 text-sm uppercase tracking-wider">Kepala Soa (Marga Adat Utama)</h5>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="p-4 bg-white rounded-2xl border border-amber-100 shadow-sm">
                        <p class="font-black text-xs text-amber-900">Soa Salhuteru</p>
                        <p class="text-[9px] text-slate-500 mt-1 uppercase font-semibold">Marga Pemimpin</p>
                    </div>
                    <div class="p-4 bg-white rounded-2xl border border-amber-100 shadow-sm">
                        <p class="font-black text-xs text-amber-900">Soa Lekatompessy</p>
                        <p class="text-[9px] text-slate-500 mt-1 uppercase font-semibold">Marga Adat Utama</p>
                    </div>
                    <div class="p-4 bg-white rounded-2xl border border-amber-100 shadow-sm">
                        <p class="font-black text-xs text-amber-900">Soa Souhoka</p>
                        <p class="text-[9px] text-slate-500 mt-1 uppercase font-semibold">Marga Pertanahan</p>
                    </div>
                    <div class="p-4 bg-white rounded-2xl border border-amber-100 shadow-sm">
                        <p class="font-black text-xs text-amber-900">Soa Waas / Lainnya</p>
                        <p class="text-[9px] text-slate-500 mt-1 uppercase font-semibold">Marga Penjaga</p>
                    </div>
                </div>
            </div>

            <!-- Penghubung -->
            <div class="flex justify-center -my-6">
                <div class="w-1.5 h-12 bg-slate-200"></div>
            </div>

            <!-- LEVEL 4: KEWANG NEGERI (TRADITIONAL ADAT GUARDIANS) -->
            <div class="text-center">
                <div class="inline-block bg-emerald-900 text-white p-6 rounded-2xl shadow-xl border border-emerald-500/20 max-w-2xl w-full text-left space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="inline-block px-3 py-1 rounded-full text-[9px] font-bold bg-emerald-500 text-white uppercase tracking-wider">
                            Lembaga Konservasi Adat
                        </span>
                        <i data-lucide="shield-check" class="w-6 h-6 text-emerald-400"></i>
                    </div>
                    <h4 class="font-extrabold text-sm sm:text-base text-emerald-300">Kewang Negeri (Penjaga Sasi Hutan & Laut)</h4>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        Kewang Negeri dipimpin oleh seorang Kepala Kewang Adat. Kewang bertugas memantau kearifan lokal Sasi (larangan pengambilan hasil alam tertentu dalam kurun waktu tertentu) di kawasan perairan terumbu karang dan hutan kelapa milik Negeri Latuhalat. Hal ini menjamin kelestarian ekologi hayati laut dari eksploitasi berlebihan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
