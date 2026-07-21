<?php
$page_title = "WebGIS Negeri Latuhalat";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil batas desa GeoJSON dari database
$geojson_data = '{"type":"FeatureCollection","features":[]}';
try {
    $stmt = $pdo->query("SELECT geojson FROM gis_boundaries LIMIT 1");
    $gis_row = $stmt->fetch();
    if ($gis_row && !empty($gis_row['geojson'])) {
        $geojson_data = $gis_row['geojson'];
    } else {
        // Fallback polygon Latuhalat jika tabel kosong
        $geojson_data = '{
            "type": "FeatureCollection",
            "features": [
                {
                    "type": "Feature",
                    "properties": { "name": "Batas Negeri Latuhalat" },
                    "geometry": {
                        "type": "Polygon",
                        "coordinates": [
                            [
                                [128.100, -3.760],
                                [128.140, -3.760],
                                [128.140, -3.780],
                                [128.100, -3.780],
                                [128.100, -3.760]
                            ]
                        ]
                    }
                }
            ]
        }';
    }
} catch (PDOException $e) {
    // Silent fallback
}

// Ambil penanda wisata
$markers_wisata = [];
try {
    $stmt = $pdo->query("SELECT id, nama, lokasi as alamat, latitude, longitude, 'Pariwisata' as jenis, foto FROM wisata WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
    $markers_wisata = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}

// Ambil penanda UMKM
$markers_umkm = [];
try {
    $stmt = $pdo->query("SELECT id, nama, produkUtama as alamat, latitude, longitude, 'UMKM' as jenis, foto FROM umkm WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
    $markers_umkm = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}

// Ambil penanda Sarpras
$markers_sarpras = [];
try {
    $stmt = $pdo->query("SELECT id, nama, alamat, latitude, longitude, jenis, 'Sarpras' as kategori, COALESCE(NULLIF(foto, ''), 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=300') as foto FROM sarana_prasarana WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
    $markers_sarpras = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}

// Gabungkan semua marker untuk list penelusuran sidebar
$all_markers = array_merge($markers_wisata, $markers_umkm, $markers_sarpras);

// Tangkap parameter zoom/pan jika dikirim dari halaman lain
$focus_lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$focus_lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;
?>

<!-- Container Utama WebGIS (Split Layout) -->
<div class="flex flex-col lg:flex-row h-[calc(100vh-68px)] overflow-hidden relative">
    
    <!-- Sidebar Kontrol WebGIS (Kiri) -->
    <div class="w-full lg:w-96 bg-white border-r border-slate-100 flex flex-col justify-between shadow-2xl relative z-10 shrink-0 h-1/3 lg:h-full">
        <!-- Header & Search -->
        <div class="p-5 border-b border-slate-50 space-y-4">
            <div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[8px] font-extrabold bg-brand-gold/15 text-brand-orange border border-brand-gold/25 uppercase tracking-wider">
                    Sistem Pemetaan Interaktif
                </span>
                <h2 class="text-lg font-extrabold text-slate-800 font-display tracking-tight mt-1">Peta Tematik Latuhalat</h2>
                <p class="text-[10px] text-slate-400">Temukan titik koordinat aset penting secara spasial</p>
            </div>

            <!-- Input Cari -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                </span>
                <input type="text" id="gisSearch" placeholder="Cari nama objek peta..." 
                       class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
        </div>

        <!-- Layer Toggles -->
        <div class="p-5 border-b border-slate-50 space-y-3.5">
            <span class="text-[9px] font-black uppercase text-slate-400 tracking-wider">Kontrol Filter Layer</span>
            <div class="space-y-2.5">
                <!-- Layer Wisata -->
                <label class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100/70 transition-colors">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span class="text-xs font-bold text-slate-700">Destinasi Wisata</span>
                    </div>
                    <input type="checkbox" id="toggleWisata" checked class="w-4 h-4 text-brand-blue rounded focus:ring-brand-blue">
                </label>

                <!-- Layer UMKM -->
                <label class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100/70 transition-colors">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-bold text-slate-700">Pelaku UMKM Rakyat</span>
                    </div>
                    <input type="checkbox" id="toggleUmkm" checked class="w-4 h-4 text-brand-blue rounded focus:ring-brand-blue">
                </label>

                <!-- Layer Sarpras -->
                <label class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100/70 transition-colors">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        <span class="text-xs font-bold text-slate-700">Sarpras / Fasilitas</span>
                    </div>
                    <input type="checkbox" id="toggleSarpras" checked class="w-4 h-4 text-brand-blue rounded focus:ring-brand-blue">
                </label>
            </div>
        </div>

        <!-- List Search Results -->
        <div class="flex-1 overflow-y-auto p-5 space-y-2" id="gisList">
            <span class="text-[9px] font-black uppercase text-slate-400 tracking-wider block mb-2">Daftar Titik Koordinat</span>
            <?php if (empty($all_markers)): ?>
                <p class="text-[11px] text-slate-400 italic">Data kosong</p>
            <?php else: ?>
                <?php foreach ($all_markers as $m): ?>
                    <div class="p-3 bg-white border border-slate-100 rounded-xl shadow-sm hover:border-brand-blue hover:bg-slate-50/40 transition-all cursor-pointer flex items-center space-x-3 gis-list-item"
                         data-lat="<?php echo $m['latitude']; ?>"
                         data-lng="<?php echo $m['longitude']; ?>"
                         data-nama="<?php echo h(strtolower($m['nama'])); ?>"
                         data-jenis="<?php echo h($m['jenis']); ?>">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 <?php 
                            if ($m['jenis'] === 'Pariwisata') echo 'bg-rose-50 text-rose-600';
                            elseif ($m['jenis'] === 'UMKM') echo 'bg-emerald-50 text-emerald-600';
                            else echo 'bg-blue-50 text-blue-600';
                        ?>">
                            <i data-lucide="<?php 
                                if ($m['jenis'] === 'Pariwisata') echo 'palmtree';
                                elseif ($m['jenis'] === 'UMKM') echo 'shopping-bag';
                                else echo 'building-2';
                            ?>" class="w-4 h-4"></i>
                        </div>
                        <div class="truncate">
                            <span class="block font-bold text-slate-800 text-xs truncate leading-normal"><?php echo h($m['nama']); ?></span>
                            <span class="block text-[9px] text-slate-400 truncate leading-none mt-0.5"><?php echo h($m['alamat']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Peta Map Canvas (Kanan / Bawah) -->
    <div class="flex-1 h-2/3 lg:h-full relative z-0">
        <!-- Floating Info Overlay (Dukungan Offline) -->
        <div class="absolute top-4 left-4 z-[1000] bg-white/95 backdrop-blur border border-slate-200/80 rounded-2xl p-4 shadow-xl max-w-xs sm:max-w-sm font-sans" id="offlineAlert">
            <div class="flex gap-3 items-start">
                <div class="w-8 h-8 rounded-full bg-amber-50 text-brand-orange flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="info" class="w-4.5 h-4.5"></i>
                </div>
                <div class="space-y-1 flex-1">
                    <h4 class="font-extrabold text-slate-800 text-xs">Koneksi & Panduan WebGIS</h4>
                    <p class="text-[10px] text-slate-500 leading-normal">
                        Latar visual peta memerlukan akses internet untuk mengunduh peta OpenStreetMap. 
                        Jika Anda <span class="font-bold text-slate-700">sedang offline</span>, seluruh penanda koordinat di panel kiri tetap dapat dibaca secara mandiri tanpa internet.
                    </p>
                    <div class="flex gap-1.5 items-center pt-1.5" id="networkStatusBadge">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Mendeteksi Koneksi...</span>
                    </div>
                </div>
                <button onclick="document.getElementById('offlineAlert').style.display='none'" class="text-slate-300 hover:text-slate-500 transition-colors shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <div id="mapCanvas" class="w-full h-full"></div>
    </div>

</div>

<!-- Scripts Pemetaan -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Registrasi Service Worker untuk cache tile peta (offline)
    if ("serviceWorker" in navigator) {
        navigator.serviceWorker.register("<?php echo BASE_URL; ?>sw.js").catch(function(){});
    }
    // Deteksi koneksi offline / online untuk WebGIS
    const statusBadge = document.getElementById('networkStatusBadge');
    function updateOnlineStatus() {
        if (statusBadge) {
            if (navigator.onLine) {
                statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span><span class="text-[9px] text-emerald-700 font-bold uppercase tracking-wider">Status: Terhubung (Peta Online)</span>';
            } else {
                statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-rose-500"></span><span class="text-[9px] text-rose-700 font-bold uppercase tracking-wider">Status: Offline (Latar Peta Kosong)</span>';
            }
        }
    }
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    // Batas Default koordinat Negeri Latuhalat (Ambon)
    const defaultLat = -3.7665;
    const defaultLng = 128.1215;
    
    // Inisialisasi Peta
    const map = window.map = L.map('mapCanvas', {
        zoomControl: false
    }).setView([defaultLat, defaultLng], 14);

    // Tambah navigasi zoom di kanan bawah
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // Muat Tile Map OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Batas Desa GeoJSON
    const boundaryGeoJSON = <?php echo $geojson_data; ?>;
    if (boundaryGeoJSON && boundaryGeoJSON.features && boundaryGeoJSON.features.length > 0) {
        L.geoJSON(boundaryGeoJSON, {
            style: {
                color: '#ffb703',      // Warna garis emas
                weight: 3,
                opacity: 0.85,
                fillColor: '#013a63',  // Isian biru
                fillOpacity: 0.12
            }
        }).addTo(map).bindPopup("<b>Kawasan Ulayat Adat Negeri Latuhalat</b>");
    }

    // Penampung Layer Markers
    const layerWisata = window.gis_wisata = L.layerGroup().addTo(map);
    const layerUmkm = window.gis_umkm = L.layerGroup().addTo(map);
    const layerSarpras = window.gis_sarpras = L.layerGroup().addTo(map);

    // Data Penanda dari PHP
    const wisataData = <?php echo json_encode($markers_wisata); ?>;
    const umkmData = <?php echo json_encode($markers_umkm); ?>;
    const sarprasData = <?php echo json_encode($markers_sarpras); ?>;

    // Desain Pin Marker Kustom
    function createCustomPin(color) {
        return L.divIcon({
            html: `<div class="w-4.5 h-4.5 rounded-full border-2 border-white shadow-lg shadow-black/40" style="background-color: ${color}"></div>`,
            className: 'custom-div-icon',
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });
    }

    const pinWisata = createCustomPin('#ef4444');  // Rose
    const pinUmkm = createCustomPin('#10b981');     // Emerald
    const pinSarpras = createCustomPin('#3b82f6');  // Blue

    // Mapping Markers Wisata
    const markersMap = {}; // Untuk pencarian klik zoom

    wisataData.forEach(item => {
        const marker = L.marker([item.latitude, item.longitude], { icon: pinWisata })
            .bindPopup(`
                <div class="p-1 space-y-2" style="width: 180px;">
                    <img src="${item.foto || 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=200'}" class="w-full h-20 object-cover rounded-lg">
                    <div>
                        <b class="text-slate-800 text-xs block leading-tight">${item.nama}</b>
                        <span class="text-[9px] text-slate-400 uppercase tracking-widest block font-bold mt-1">Destinasi Wisata</span>
                    </div>
                </div>
            `);
        layerWisata.addLayer(marker);
        markersMap[`${item.latitude}_${item.longitude}`] = marker;
    });

    // Mapping Markers UMKM
    umkmData.forEach(item => {
        const marker = L.marker([item.latitude, item.longitude], { icon: pinUmkm })
            .bindPopup(`
                <div class="p-1 space-y-2" style="width: 180px;">
                    <img src="${item.foto || 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&q=80&w=200'}" class="w-full h-20 object-cover rounded-lg">
                    <div>
                        <b class="text-slate-800 text-xs block leading-tight">${item.nama}</b>
                        <span class="text-[9px] text-emerald-600 uppercase tracking-widest block font-bold mt-1">UMKM Kreatif</span>
                    </div>
                </div>
            `);
        layerUmkm.addLayer(marker);
        markersMap[`${item.latitude}_${item.longitude}`] = marker;
    });

    // Mapping Markers Sarpras
    sarprasData.forEach(item => {
        const marker = L.marker([item.latitude, item.longitude], { icon: pinSarpras })
            .bindPopup(`
                <div class="p-1 space-y-2" style="width: 180px;">
                    <img src="${item.foto}" class="w-full h-20 object-cover rounded-lg">
                    <div>
                        <b class="text-slate-800 text-xs block leading-tight">${item.nama}</b>
                        <span class="text-[9px] text-blue-600 uppercase tracking-widest block font-bold mt-1">${item.jenis}</span>
                    </div>
                </div>
            `);
        layerSarpras.addLayer(marker);
        markersMap[`${item.latitude}_${item.longitude}`] = marker;
    });

    // Kontrol Checklist Layer
    const checkWisata = document.getElementById('toggleWisata');
    const checkUmkm = document.getElementById('toggleUmkm');
    const checkSarpras = document.getElementById('toggleSarpras');

    if (checkWisata) {
        checkWisata.addEventListener('change', function() {
            if (this.checked) map.addLayer(layerWisata);
            else map.removeLayer(layerWisata);
        });
    }

    if (checkUmkm) {
        checkUmkm.addEventListener('change', function() {
            if (this.checked) map.addLayer(layerUmkm);
            else map.removeLayer(layerUmkm);
        });
    }

    if (checkSarpras) {
        checkSarpras.addEventListener('change', function() {
            if (this.checked) map.addLayer(layerSarpras);
            else map.removeLayer(layerSarpras);
        });
    }

    // Fungsionalitas Klik Item Sidebar -> Zoom & Open Popup
    const sidebarItems = document.querySelectorAll('.gis-list-item');
    sidebarItems.forEach(item => {
        item.addEventListener('click', function() {
            const lat = parseFloat(this.getAttribute('data-lat'));
            const lng = parseFloat(this.getAttribute('data-lng'));
            const key = `${lat}_${lng}`;

            map.setView([lat, lng], 17);
            
            const marker = markersMap[key];
            if (marker) {
                // Ensure the layer is checked and visible
                const jenis = this.getAttribute('data-jenis');
                if (jenis === 'Pariwisata' && checkWisata && !checkWisata.checked) {
                    checkWisata.click();
                } else if (jenis === 'UMKM' && checkUmkm && !checkUmkm.checked) {
                    checkUmkm.click();
                } else if (jenis === 'Sarpras' && checkSarpras && !checkSarpras.checked) {
                    checkSarpras.click();
                }
                marker.openPopup();
            }
        });
    });

    // Fungsionalitas Pencarian Sidebar
    const searchInput = document.getElementById('gisSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            sidebarItems.forEach(item => {
                const name = item.getAttribute('data-nama');
                if (name.includes(query)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    }

    // Deteksi Parameter Zoom dari Halaman Lain
    <?php if ($focus_lat && $focus_lng): ?>
        const fLat = <?php echo $focus_lat; ?>;
        const fLng = <?php echo $focus_lng; ?>;
        map.setView([fLat, fLng], 17);
        const focusKey = `${fLat}_${fLng}`;
        const focusMarker = markersMap[focusKey];
        if (focusMarker) {
            focusMarker.openPopup();
        }
    <?php endif; ?>
});
</script>

<?php include 'includes/section_webgis_tools.php'; ?>
<?php include 'includes/footer.php'; ?>
