<?php
/* Section tambahan: Grafik Demografi (v3) — Chart.js. */
function _c2(PDO $p, $sql) { try { return $p->query($sql)->fetchAll(); } catch (Throwable $e) { return []; } }
$g_jk    = _c2($pdo, "SELECT jenis_kelamin j, COUNT(*) c FROM penduduk GROUP BY jenis_kelamin");
$g_agama = _c2($pdo, "SELECT agama a, COUNT(*) c FROM penduduk GROUP BY agama");
$g_didik = _c2($pdo, "SELECT pendidikan p, COUNT(*) c FROM penduduk GROUP BY pendidikan ORDER BY c DESC LIMIT 10");
$g_kerja = _c2($pdo, "SELECT pekerjaan p, COUNT(*) c FROM penduduk GROUP BY pekerjaan ORDER BY c DESC LIMIT 10");
$g_usia  = _c2($pdo, "SELECT
    CASE
        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 5   THEN '0-4'
        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 15  THEN '5-14'
        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 25  THEN '15-24'
        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 45  THEN '25-44'
        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 65  THEN '45-64'
        ELSE '65+' END g, COUNT(*) c
    FROM penduduk WHERE tanggal_lahir IS NOT NULL GROUP BY g");
$g_bansos= _c2($pdo, "SELECT COALESCE(jenis_bantuan,jenis,'Lainnya') j, COUNT(*) c FROM bansos GROUP BY j ORDER BY c DESC LIMIT 8");
?>
<section class="max-w-7xl mx-auto px-4 py-10">
    <h2 class="font-display text-2xl font-extrabold text-brand-dark text-center mb-6">Grafik Demografi Negeri</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Jenis Kelamin</h3><canvas id="gJK"></canvas></div>
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Agama</h3><canvas id="gAgama"></canvas></div>
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Kelompok Usia</h3><canvas id="gUsia"></canvas></div>
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Pendidikan</h3><canvas id="gDidik"></canvas></div>
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Pekerjaan</h3><canvas id="gKerja"></canvas></div>
        <div class="bg-white rounded-2xl p-5 shadow border border-slate-100"><h3 class="text-xs font-bold text-slate-600 mb-2">Bantuan Sosial</h3><canvas id="gBansos"></canvas></div>
    </div>
</section>
<script>
const palette = ['#013a63','#2a6f97','#00a896','#ffb703','#fb8500','#e11d48','#7c3aed','#00b4d8','#22c55e','#8b5cf6'];
const mk = (id,type,rows,labelKey,valKey) => {
    const el = document.getElementById(id); if(!el||!rows.length) return;
    new Chart(el,{type,data:{labels:rows.map(r=>r[labelKey]||'-'),datasets:[{data:rows.map(r=>r[valKey]),backgroundColor:palette}]},options:{plugins:{legend:{position:'bottom',labels:{font:{size:10}}}}}});
};
mk('gJK','pie',<?php echo json_encode($g_jk); ?>,'j','c');
mk('gAgama','doughnut',<?php echo json_encode($g_agama); ?>,'a','c');
mk('gUsia','bar',<?php echo json_encode($g_usia); ?>,'g','c');
mk('gDidik','bar',<?php echo json_encode($g_didik); ?>,'p','c');
mk('gKerja','bar',<?php echo json_encode($g_kerja); ?>,'p','c');
mk('gBansos','polarArea',<?php echo json_encode($g_bansos); ?>,'j','c');
</script>
