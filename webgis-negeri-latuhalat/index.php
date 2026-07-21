<?php
// Portal-first: arahkan pengunjung baru ke halaman portal
require_once __DIR__ . '/config/config.php';
if (empty($_COOKIE['portal_choice']) && empty($_SESSION['admin_user']) && basename($_SERVER['PHP_SELF']) === 'index.php') {
    header('Location: ' . BASE_URL . 'portal.php');
    exit;
}
?>
<?php
$page_title = "Portal Resmi & WebGIS Negeri Latuhalat";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil Statistik dari database
try {
    // Total Penduduk
    $stmt = $pdo->query("SELECT COUNT(*) FROM penduduk");
    $total_penduduk = $stmt->fetchColumn();

    // Total KK
    $stmt = $pdo->query("SELECT COUNT(*) FROM kk");
    $total_kk = $stmt->fetchColumn();

    // Total Aparatur
    $stmt = $pdo->query("SELECT COUNT(*) FROM aparatur");
    $total_aparatur = $stmt->fetchColumn();

    // Total UMKM
    $stmt = $pdo->query("SELECT COUNT(*) FROM umkm");
    $total_umkm = $stmt->fetchColumn();

    // Total Wisata
    $stmt = $pdo->query("SELECT COUNT(*) FROM wisata");
    $total_wisata = $stmt->fetchColumn();

    // Total Sarpras
    $stmt = $pdo->query("SELECT COUNT(*) FROM sarana_prasarana");
    $total_sarpras = $stmt->fetchColumn();

    // Ambil 3 Berita Terbaru
    $stmt = $pdo->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");
    $berita_list = $stmt->fetchAll();

    // Ambil 2 Agenda Terdekat
    $stmt = $pdo->query("SELECT * FROM agenda ORDER BY tanggal ASC LIMIT 2");
    $agenda_list = $stmt->fetchAll();

    // Ambil 2 Pengumuman Aktif Terbaru
    $stmt = $pdo->query("SELECT * FROM pengumuman WHERE status = 'Aktif' ORDER BY tanggal DESC LIMIT 2");
    $pengumuman_list = $stmt->fetchAll();

} catch (PDOException $e) {
    // Fallback default jika terjadi kendala pada kueri
    $total_penduduk = 1250;
    $total_kk = 320;
    $total_aparatur = 12;
    $total_umkm = 24;
    $total_wisata = 6;
    $total_sarpras = 15;
    $berita_list = [];
    $agenda_list = [];
    $pengumuman_list = [];
}
?>

<!-- Section 1: Hero Banner -->
<div class="relative bg-gradient-to-r from-brand-dark via-brand-medium to-brand-blue py-24 px-4 sm:px-6 lg:px-8 overflow-hidden text-white border-b-8 border-brand-gold">
    <!-- Background abstract patterns -->
    <div class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=1200')] bg-cover bg-center"></div>
    <div class="absolute -top-10 -right-10 w-96 h-96 bg-brand-gold/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-10 -left-10 w-96 h-96 bg-brand-sky/20 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
        <div class="max-w-2xl text-left space-y-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-gold/20 text-brand-gold border border-brand-gold/30">
                <i data-lucide="compass" class="w-3.5 h-3.5 mr-1.5 animate-spin-slow"></i> Portal Resmi Negeri Adat
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight font-display text-white">
                Selamat Datang di <br><span class="text-brand-gold">Negeri Latuhalat</span>
            </h1>
            <p class="text-base sm:text-lg text-slate-200 leading-relaxed max-w-xl">
                Sistem Informasi Geografis (WebGIS) & Portal Pelayanan Transparansi Publik Pemerintah Negeri Latuhalat, Kecamatan Nusaniwe, Kota Ambon, Provinsi Maluku.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="webgis.php" class="flex items-center space-x-2 bg-brand-gold hover:bg-brand-gold/90 text-brand-dark px-6 py-3.5 rounded-xl text-sm font-extrabold shadow-lg transition-transform hover:-translate-y-1">
                    <i data-lucide="map" class="w-4 h-4"></i>
                    <span>Eksplorasi WebGIS</span>
                </a>
                <a href="profil.php" class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 px-6 py-3.5 rounded-xl text-sm font-bold transition-all hover:bg-white/15">
                    <span>Profil Desa</span>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- Hero Graphic Board -->
        <div class="w-full lg:w-96 shrink-0 bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl space-y-4">
            <div class="flex items-center space-x-3 border-b border-white/15 pb-4">
                <div class="w-10 h-10 bg-brand-gold rounded-full flex items-center justify-center">
                    <i data-lucide="award" class="w-5 h-5 text-brand-dark"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-sm text-brand-gold">Cuci Negeri & Sasi Adat</h3>
                    <p class="text-[10px] text-slate-300">Kelestarian Adat Sejak Leluhur</p>
                </div>
            </div>
            <p class="text-xs text-slate-200 leading-relaxed italic">
                "Menjunjung tinggi falsafah hidup orang bersaudara, melestarikan adat pusaka Cuci Negeri, dan menjaga ekosistem laut melalui kearifan lokal Sasi."
            </p>
            <div class="grid grid-cols-2 gap-3 text-center pt-2">
                <div class="bg-white/5 rounded-lg p-2.5 border border-white/10">
                    <span class="block text-lg font-bold text-brand-gold"><?php echo h($total_penduduk); ?></span>
                    <span class="text-[9px] text-slate-300 uppercase font-semibold">Penduduk</span>
                </div>
                <div class="bg-white/5 rounded-lg p-2.5 border border-white/10">
                    <span class="block text-lg font-bold text-brand-sky"><?php echo h($total_umkm); ?></span>
                    <span class="text-[9px] text-slate-300 uppercase font-semibold">UMKM Aktif</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 2: Dashboard Statistik Lengkap (dipindah dari bawah agar tidak terlalu panjang) -->
<div class="-mt-8 relative z-20">
</div>

<!-- Section 3: Sambutan Raja / Kades -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-4 relative h-80 lg:h-auto min-h-[350px] bg-brand-dark flex items-center justify-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400" alt="Audy Salhuteru" class="absolute inset-0 w-full h-full object-cover object-top opacity-90">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/30 to-transparent"></div>
            <div class="absolute bottom-6 left-6 right-6 text-white text-center">
                <h5 class="text-lg font-extrabold">Audy Salhuteru, S.Sos</h5>
                <p class="text-xs text-brand-gold font-medium uppercase tracking-widest mt-0.5">Kepala Pemerintah Negeri (Raja)</p>
            </div>
        </div>
        <div class="lg:col-span-8 p-8 sm:p-12 flex flex-col justify-center space-y-6">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-800 font-display border-b-4 border-brand-gold pb-3 self-start">
                Sambutan Kepala Pemerintah Negeri
            </h2>
            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                <em>Syalom, Assalamu'alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera bagi Kita Semua.</em>
            </p>
            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                Puji dan syukur kami panjatkan kehadirat Tuhan Yang Maha Kuasa, karena atas perkenan-Nya website resmi Pemerintah Negeri Latuhalat dapat hadir untuk seluruh warga dan khalayak umum. Website ini dilengkapi dengan teknologi Sistem Informasi Geografis (WebGIS) untuk memetakan batas wilayah, fasilitas umum, sebaran potensi kelautan, hingga destinasi wisata ikonik kami seperti Pantai Namalatu dan Tebing Pintu Kota.
            </p>
            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                Melalui portal ini, kami berkomitmen untuk mewujudkan pemerintahan yang transparan, melayani secara cepat, serta mempromosikan UMKM desa agar semakin mandiri. Mari kita bersama-sama membangun Negeri Latuhalat yang maju, harmonis, dan lestari. Terima kasih.
            </p>
            <div class="flex items-center space-x-3 self-end text-right pt-2 border-t border-slate-100 w-full justify-end">
                <div>
                    <p class="font-extrabold text-sm text-slate-800">Audy Salhuteru, S.Sos</p>
                    <p class="text-xs text-slate-400 font-medium">Raja Negeri Latuhalat</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 4: WebGIS Preview Map -->
<div class="bg-slate-50 border-y border-slate-200/60 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-blue">Sistem Informasi Geografis</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-800 font-display">
                Peta Batas Wilayah & Objek Desa
            </h2>
            <p class="text-sm text-slate-500">
                Visualisasi interaktif batas wilayah adat, sarana kesehatan, titik pariwisata, serta sebaran industri kreatif (UMKM) Negeri Latuhalat.
            </p>
        </div>

        <div class="relative">
            <!-- Map Container -->
            <div id="map"></div>
            
            <div class="absolute bottom-6 right-6 z-[1000] bg-white rounded-xl shadow-lg border border-slate-100 p-4 max-w-xs hidden sm:block">
                <h5 class="text-xs font-extrabold text-brand-dark mb-2.5 flex items-center"><i data-lucide="layers" class="w-3.5 h-3.5 mr-1 text-brand-gold"></i> Legenda Peta</h5>
                <div class="space-y-2 text-[11px] font-semibold text-slate-600">
                    <div class="flex items-center"><span class="w-4 h-4 rounded bg-brand-sky opacity-40 border border-brand-blue mr-2.5"></span> Batas Wilayah Desa</div>
                    <div class="flex items-center"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 mr-2.5 shrink-0"></i> Destinasi Wisata</div>
                    <div class="flex items-center"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-teal-500 mr-2.5 shrink-0"></i> UMKM & Potensi</div>
                    <div class="flex items-center"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-500 mr-2.5 shrink-0"></i> Fasilitas Publik</div>
                </div>
            </div>
        </div>

        <div class="text-center pt-2">
            <a href="webgis.php" class="inline-flex items-center space-x-2 bg-brand-dark hover:bg-brand-medium text-white px-8 py-4 rounded-2xl text-xs font-extrabold shadow-lg transition-transform hover:-translate-y-1">
                <i data-lucide="map" class="w-4 h-4 text-brand-gold"></i>
                <span>Buka Peta WebGIS Layar Penuh</span>
            </a>
        </div>
    </div>
</div>

<!-- Section 5: Berita, Agenda, dan Pengumuman -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Kolom Kiri: Berita (8/12) -->
        <div class="lg:col-span-8 space-y-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-2xl font-extrabold text-slate-800 font-display flex items-center">
                    <i data-lucide="book-open" class="w-5.5 h-5.5 mr-2.5 text-brand-blue"></i> Kabar Berita Terbaru
                </h3>
                <a href="berita.php" class="text-xs font-bold text-brand-blue hover:text-brand-medium hover:underline flex items-center">
                    Semua Berita <i data-lucide="chevron-right" class="w-3.5 h-3.5 ml-0.5"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php if (empty($berita_list)): ?>
                    <p class="text-sm text-slate-400 col-span-3 italic">Belum ada berita yang diterbitkan.</p>
                <?php else: ?>
                    <?php foreach ($berita_list as $b): ?>
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-md hover:shadow-xl transition-all overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="relative h-44 bg-slate-100">
                                    <img src="<?php echo h($b['foto'] ?: 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&q=80&w=300'); ?>" alt="<?php echo h($b['judul']); ?>" class="w-full h-full object-cover">
                                    <span class="absolute top-3 left-3 bg-brand-dark/80 backdrop-blur-md text-brand-gold px-2.5 py-1 rounded-md text-[9px] font-bold uppercase tracking-wider">
                                        <?php echo h($b['kategori']); ?>
                                    </span>
                                </div>
                                <div class="p-5 space-y-2">
                                    <p class="text-[10px] text-slate-400 font-semibold uppercase flex items-center">
                                        <i data-lucide="calendar" class="w-3 h-3 mr-1 text-slate-400"></i>
                                        <?php echo date('d M Y', strtotime($b['tanggal'])); ?>
                                    </p>
                                    <h4 class="font-extrabold text-slate-800 text-sm tracking-tight line-clamp-2 hover:text-brand-blue transition-colors">
                                        <a href="berita-detail.php?id=<?php echo $b['id']; ?>"><?php echo h($b['judul']); ?></a>
                                    </h4>
                                    <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                        <?php echo strip_tags($b['konten']); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-2 border-t border-slate-50">
                                <a href="berita-detail.php?id=<?php echo $b['id']; ?>" class="inline-flex items-center text-xs font-bold text-brand-blue hover:text-brand-gold">
                                    Baca Selengkapnya <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Agenda & Pengumuman (4/12) -->
        <div class="lg:col-span-4 space-y-10">
            
            <!-- Pengumuman Section -->
            <div class="space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-extrabold text-slate-800 font-display flex items-center">
                        <i data-lucide="bell" class="w-4.5 h-4.5 mr-2 text-rose-500"></i> Pengumuman
                    </h3>
                    <a href="pengumuman.php" class="text-[11px] font-bold text-rose-500 hover:underline">Semua</a>
                </div>

                <div class="space-y-4">
                    <?php if (empty($pengumuman_list)): ?>
                        <p class="text-xs text-slate-400 italic">Tidak ada pengumuman aktif.</p>
                    <?php else: ?>
                        <?php foreach ($pengumuman_list as $p): ?>
                            <div class="bg-rose-50/50 border-l-4 border-rose-500 rounded-r-xl p-4 space-y-2">
                                <p class="text-[9px] text-slate-400 font-semibold flex items-center">
                                    <i data-lucide="clock" class="w-3 h-3 mr-1 text-rose-400"></i>
                                    <?php echo date('d M Y', strtotime($p['tanggal'])); ?>
                                </p>
                                <h4 class="font-extrabold text-slate-800 text-xs tracking-tight leading-snug">
                                    <?php echo h($p['judul']); ?>
                                </h4>
                                <p class="text-[11px] text-slate-500 line-clamp-3 leading-relaxed">
                                    <?php echo h($p['konten']); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Agenda Section -->
            <div class="space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-extrabold text-slate-800 font-display flex items-center">
                        <i data-lucide="calendar" class="w-4.5 h-4.5 mr-2 text-amber-500"></i> Agenda Kegiatan
                    </h3>
                    <a href="agenda.php" class="text-[11px] font-bold text-amber-600 hover:underline">Semua</a>
                </div>

                <div class="space-y-4">
                    <?php if (empty($agenda_list)): ?>
                        <p class="text-xs text-slate-400 italic">Belum ada agenda terdekat.</p>
                    <?php else: ?>
                        <?php foreach ($agenda_list as $a): ?>
                            <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm flex space-x-3.5 items-start">
                                <div class="bg-amber-50 text-amber-600 rounded-lg p-2 flex flex-col items-center justify-center shrink-0 w-11">
                                    <span class="text-xs font-bold leading-none"><?php echo date('d', strtotime($a['tanggal'])); ?></span>
                                    <span class="text-[9px] font-bold uppercase mt-1 tracking-wider"><?php echo date('M', strtotime($a['tanggal'])); ?></span>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="font-extrabold text-slate-800 text-xs tracking-tight">
                                        <?php echo h($a['judul']); ?>
                                    </h4>
                                    <p class="text-[10px] text-slate-400 flex items-center">
                                        <i data-lucide="clock" class="w-3 h-3 mr-1"></i> <?php echo h($a['waktu']); ?>
                                    </p>
                                    <p class="text-[10px] text-slate-500 flex items-center">
                                        <i data-lucide="map-pin" class="w-3 h-3 mr-1 text-rose-400"></i> <?php echo h($a['lokasi']); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Leaflet WebGIS Script -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi Peta (Latuhalat, Ambon)
        var map = L.map('map').setView([-3.766, 128.127], 13.5);

        // Tambah OSM Basemap Tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Batas wilayah GeoJSON dari database
        <?php
        try {
            $stmt = $pdo->query("SELECT geojson FROM gis_boundaries LIMIT 1");
            $geojson_str = $stmt->fetchColumn();
            if ($geojson_str) {
                echo "var boundaryData = " . $geojson_str . ";\n";
                echo "L.geoJSON(boundaryData, {
                    style: function(feature) {
                        return {
                            fillColor: '#0ea5e9',
                            fillOpacity: 0.15,
                            color: '#0284c7',
                            weight: 3,
                            dashArray: '4'
                        };
                    }
                }).addTo(map);\n";
            }
        } catch (Exception $e) {}
        ?>

        // Ambil Data Penanda/Marker dari database (Wisata, UMKM, Sarpras, Potensi)
        var markers = [];

        <?php
        // Wisata Markers
        try {
            $stmt = $pdo->query("SELECT * FROM wisata WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
            $wisata_markers = $stmt->fetchAll();
            foreach ($wisata_markers as $m) {
                echo "L.marker([" . $m['latitude'] . ", " . $m['longitude'] . "]).addTo(map)
                    .bindPopup('<div class=\"p-1\"><span class=\"inline-block bg-rose-100 text-rose-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-1.5\">Wisata</span><h4 class=\"font-extrabold text-sm mb-1 text-slate-800\">" . addslashes(h($m['nama'])) . "</h4><p class=\"text-xs text-slate-500 mb-1.5\">" . addslashes(h($m['lokasi'])) . "</p><p class=\"text-xs text-brand-dark font-semibold\">Tiket: " . addslashes(h($m['tiketMasuk'])) . "</p></div>');\n";
            }
        } catch (Exception $e) {}

        // UMKM Markers
        try {
            $stmt = $pdo->query("SELECT * FROM umkm WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
            $umkm_markers = $stmt->fetchAll();
            foreach ($umkm_markers as $m) {
                echo "L.marker([" . $m['latitude'] . ", " . $m['longitude'] . "]).addTo(map)
                    .bindPopup('<div class=\"p-1\"><span class=\"inline-block bg-teal-100 text-teal-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-1.5\">UMKM</span><h4 class=\"font-extrabold text-sm mb-1 text-slate-800\">" . addslashes(h($m['nama'])) . "</h4><p class=\"text-xs text-slate-500 mb-1\">Pemilik: " . addslashes(h($m['namaPemilik'])) . "</p><p class=\"text-[11px] text-slate-500 mb-1.5\">" . addslashes(h($m['produkUtama'])) . "</p><p class=\"text-xs text-brand-teal font-semibold\">Kontak: " . addslashes(h($m['kontak'])) . "</p></div>');\n";
            }
        } catch (Exception $e) {}

        // Sarana Prasarana Markers
        try {
            $stmt = $pdo->query("SELECT * FROM sarana_prasarana WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
            $sarpras_markers = $stmt->fetchAll();
            foreach ($sarpras_markers as $m) {
                echo "L.marker([" . $m['latitude'] . ", " . $m['longitude'] . "]).addTo(map)
                    .bindPopup('<div class=\"p-1\"><span class=\"inline-block bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-1.5\">" . addslashes(h($m['jenis'])) . "</span><h4 class=\"font-extrabold text-sm mb-1 text-slate-800\">" . addslashes(h($m['nama'])) . "</h4><p class=\"text-xs text-slate-500 mb-1\">" . addslashes(h($m['alamat'])) . "</p></div>');\n";
            }
        } catch (Exception $e) {}
        ?>
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php include 'includes/footer.php'; ?>
