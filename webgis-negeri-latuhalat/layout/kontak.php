<?php
$page_title = "Hubungi Kami";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (!empty($nama) && !empty($pesan)) {
        // Tampilkan pesan berhasil kirim (secara simulasi)
        $success_message = "Terima kasih, Bpk/Ibu $nama! Aspirasi/pesan Anda berhasil terkirim dan akan segera kami tindaklanjuti.";
    } else {
        $error_message = "Mohon lengkapi kolom nama dan isi pesan terlebih dahulu.";
    }
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Hubungi Layanan Pengaduan
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Sampaikan aspirasi, saran pembangunan, pengaduan keluhan, atau pertanyaan administrasi langsung ke Kantor Pemerintah Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Form Pengiriman Aspirasi -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-100 shadow-xl p-8 sm:p-10 space-y-6">
            <div>
                <h3 class="font-extrabold text-slate-800 text-lg sm:text-xl tracking-tight font-display">Kirim Pesan / Aspirasi</h3>
                <p class="text-xs text-slate-400 mt-1">Kami menghargai setiap masukan Anda demi kemajuan pembangunan Negeri Latuhalat</p>
            </div>

            <?php if (!empty($success_message)): ?>
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-start space-x-2">
                    <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 text-emerald-600"></i>
                    <span><?php echo h($success_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-start space-x-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 text-rose-600"></i>
                    <span><?php echo h($error_message); ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-600">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" required placeholder="Masukkan nama..." 
                               class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-600">Alamat Email</label>
                        <input type="email" name="email" placeholder="contoh@email.com" 
                               class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-600">Isi Pengaduan / Aspirasi <span class="text-rose-500">*</span></label>
                    <textarea name="pesan" required rows="5" placeholder="Tuliskan aspirasi secara detail..." 
                              class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue"></textarea>
                </div>

                <button type="submit" class="w-full sm:w-auto bg-brand-dark hover:bg-brand-medium text-white px-6 py-3 rounded-xl font-bold text-xs transition-all shadow-md flex items-center justify-center space-x-2 cursor-pointer">
                    <i data-lucide="send" class="w-4 h-4 text-brand-gold"></i>
                    <span>Kirim Aspirasi</span>
                </button>
            </form>
        </div>

        <!-- Info Kontak & Mini Map -->
        <div class="lg:col-span-5 space-y-8">
            <div class="bg-slate-900 text-white rounded-3xl p-8 shadow-xl border border-brand-gold/10 space-y-6">
                <h3 class="font-extrabold text-brand-gold text-lg font-display">Kontor Pemerintah Negeri</h3>
                
                <div class="space-y-4 text-xs sm:text-sm">
                    <div class="flex items-start space-x-3.5">
                        <i data-lucide="map-pin" class="w-5 h-5 text-brand-gold shrink-0 mt-0.5"></i>
                        <p class="text-slate-300 leading-relaxed">
                            Jl. Raya Latuhalat, Kec. Nusaniwe, Kota Ambon, Maluku, Indonesia 97118
                        </p>
                    </div>
                    <div class="flex items-center space-x-3.5">
                        <i data-lucide="phone" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <p class="text-slate-300 font-semibold">+62 811-477-1234</p>
                    </div>
                    <div class="flex items-center space-x-3.5">
                        <i data-lucide="mail" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <p class="text-slate-300 font-semibold">pemneg@latuhalat.negeri.id</p>
                    </div>
                    <div class="flex items-center space-x-3.5">
                        <i data-lucide="clock" class="w-5 h-5 text-brand-gold shrink-0"></i>
                        <p class="text-slate-300 leading-normal">
                            Senin - Jumat: 09:00 - 15:00 WIT<br>Sabtu & Minggu: Tutup Pelayanan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mini Map -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden p-6 space-y-4">
                <h4 class="font-extrabold text-slate-800 text-xs sm:text-sm">Lokasi Kantor Negeri</h4>
                <div id="miniMap" class="h-64 rounded-2xl bg-slate-100 border border-slate-200"></div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi peta mini
    const lat = -3.7665;
    const lng = 128.1215;
    const map = L.map('miniMap').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<b>Kantor Pemerintah Negeri Latuhalat</b><br>Kec. Nusaniwe, Ambon')
        .openPopup();
});
</script>

<?php include 'includes/footer.php'; ?>
