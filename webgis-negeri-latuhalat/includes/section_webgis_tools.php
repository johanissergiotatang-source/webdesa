<?php
/* Section: Perangkat WebGIS (v3.1) — Fullscreen, Cetak Peta, Export GeoJSON, Skala & Ukur.
   Menunggu map siap sebelum inisialisasi (window.map dari webgis.php). */
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.css">
<script src="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-measure@3.1.0/dist/leaflet-measure.css">
<script src="https://cdn.jsdelivr.net/npm/leaflet-measure@3.1.0/dist/leaflet-measure.js"></script>

<section class="max-w-7xl mx-auto px-4 py-8" id="webgis-tools">
    <div class="bg-white rounded-2xl border border-slate-100 shadow p-5">
        <div class="flex flex-wrap items-center gap-3">
            <h3 class="font-bold text-slate-700 text-sm flex-1">🗺️ Perangkat WebGIS</h3>
            <button type="button" id="btnFs"     class="text-xs font-bold px-3 py-1.5 rounded-lg bg-brand-blue text-white hover:opacity-90">Fullscreen</button>
            <button type="button" id="btnPrint"  class="text-xs font-bold px-3 py-1.5 rounded-lg bg-brand-dark text-white hover:opacity-90">Cetak Peta</button>
            <button type="button" id="btnExport" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-600 text-white hover:opacity-90">Export GeoJSON</button>
        </div>
        <p class="text-[11px] text-slate-500 mt-3">Skala &amp; tool ukur otomatis muncul di sudut peta. Ikon fullscreen tersedia di kiri atas peta.</p>
    </div>
</section>

<script>
(function(){
    function ready(fn){
        if (window.map) return fn(window.map);
        var tries = 0;
        var iv = setInterval(function(){
            if (window.map) { clearInterval(iv); fn(window.map); }
            else if (++tries > 100) { clearInterval(iv); }
        }, 100);
    }

    ready(function(map){
        // Skala
        try { L.control.scale({imperial:false, position:'bottomleft'}).addTo(map); } catch(e){}

        // Fullscreen control di peta
        try { if (L.control.fullscreen) L.control.fullscreen({position:'topleft', title:'Layar Penuh'}).addTo(map); } catch(e){}

        // Measure
        try {
            if (L.control.measure) L.control.measure({
                position:'topleft', primaryLengthUnit:'meters', secondaryLengthUnit:'kilometers',
                primaryAreaUnit:'sqmeters', activeColor:'#ffb703', completedColor:'#013a63'
            }).addTo(map);
        } catch(e){}

        // Tombol Fullscreen
        var btnFs = document.getElementById('btnFs');
        if (btnFs) btnFs.addEventListener('click', function(){
            var el = document.getElementById('mapCanvas') || document.getElementById('map');
            if (map.toggleFullscreen) { map.toggleFullscreen(); return; }
            if (el && el.requestFullscreen) el.requestFullscreen();
            else if (document.fullscreenElement && document.exitFullscreen) document.exitFullscreen();
            setTimeout(function(){ try { map.invalidateSize(); } catch(e){} }, 400);
        });

        // Tombol Cetak Peta
        var btnPrint = document.getElementById('btnPrint');
        if (btnPrint) btnPrint.addEventListener('click', function(){ window.print(); });

        // Tombol Export GeoJSON — kumpulkan dari layer aktif yang dikenal
        var btnExport = document.getElementById('btnExport');
        if (btnExport) btnExport.addEventListener('click', function(){
            var groups = {
                wisata:  window.gis_wisata,
                umkm:    window.gis_umkm,
                sarpras: window.gis_sarpras
            };
            var fc = { type:'FeatureCollection', features:[] };
            Object.keys(groups).forEach(function(k){
                var g = groups[k];
                if (!g) return;
                try {
                    var gj = g.toGeoJSON();
                    (gj.features || [gj]).forEach(function(f){
                        f.properties = Object.assign({ layer:k }, f.properties || {});
                        fc.features.push(f);
                    });
                } catch(e){}
            });
            if (fc.features.length === 0) {
                alert('Belum ada data layer yang bisa diekspor.');
                return;
            }
            var blob = new Blob([JSON.stringify(fc, null, 2)], { type:'application/geo+json' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'webgis-latuhalat-' + new Date().toISOString().slice(0,10) + '.geojson';
            document.body.appendChild(a); a.click(); a.remove();
        });
    });
})();
</script>
<style>
@media print {
    nav, footer, #webgis-tools, .leaflet-control { display:none !important; }
    #map, #mapCanvas { height: 90vh !important; }
}
</style>
