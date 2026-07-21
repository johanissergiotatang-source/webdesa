<?php
$page_title = "Bantuan Sosial (Bansos)";
require_once 'config/config.php';
require_once 'config/database.php';

// ==== Role detection ====
$__role = $_SESSION['admin_role'] ?? '';
$__name = $_SESSION['admin_name'] ?? '';
$is_admin    = ($__role === 'Administrator');
$is_sekdes   = ($__role === 'Raja Negeri');   // Sekdes (sebelumnya Kades) memakai role Raja Negeri
$is_operator = ($__role === 'Operator Negeri');
$is_staff    = $is_admin || $is_sekdes || $is_operator;

include 'includes/header.php';
include 'includes/navbar.php';

// ==== Statistik umum ====
try {
    $total_kurang_mampu = (int)$pdo->query("SELECT COUNT(*) FROM penduduk WHERE klasifikasiSosial='Kurang Mampu'")->fetchColumn();
    $total_penerima     = (int)$pdo->query("SELECT COUNT(*) FROM penduduk WHERE bansosType IS NOT NULL AND bansosType<>'' AND bansosType<>'Tidak Ada'")->fetchColumn();
    $total_blt          = (int)$pdo->query("SELECT COUNT(*) FROM penduduk WHERE bansosType='BLT Dana Desa'")->fetchColumn();
    $total_pkh          = (int)$pdo->query("SELECT COUNT(*) FROM penduduk WHERE bansosType='PKH'")->fetchColumn();
    $total_bpnt         = (int)$pdo->query("SELECT COUNT(*) FROM penduduk WHERE bansosType='BPNT'")->fetchColumn();
    $total_penduduk     = (int)$pdo->query("SELECT COUNT(*) FROM penduduk")->fetchColumn();
} catch (PDOException $e) {
    $total_kurang_mampu=$total_penerima=$total_blt=$total_pkh=$total_bpnt=$total_penduduk=0;
}

// ==== NIK search (warga) ====
$nik_query = isset($_POST['nik']) ? trim($_POST['nik']) : '';
$searched = false; $bansos_result = null;
if (!empty($nik_query) && !$is_staff) {
    $searched = true;
    try {
        $s = $pdo->prepare("SELECT * FROM penduduk WHERE nik = ?");
        $s->execute([$nik_query]);
        $bansos_result = $s->fetch();
    } catch (PDOException $e) { $bansos_result = null; }
}

// ==== Data untuk panel staff ====
$penerima_rows = []; $per_dusun = []; $non_penerima_kurangmampu = [];
if ($is_staff) {
    try {
        $penerima_rows = $pdo->query(
            "SELECT nik,nama,dusun,rt,rw,pekerjaan,klasifikasiSosial,bansosType
             FROM penduduk
             WHERE bansosType IS NOT NULL AND bansosType<>'' AND bansosType<>'Tidak Ada'
             ORDER BY dusun,nama"
        )->fetchAll();
        $per_dusun = $pdo->query(
            "SELECT dusun,
                    SUM(CASE WHEN bansosType='BLT Dana Desa' THEN 1 ELSE 0 END) AS blt,
                    SUM(CASE WHEN bansosType='PKH' THEN 1 ELSE 0 END) AS pkh,
                    SUM(CASE WHEN bansosType='BPNT' THEN 1 ELSE 0 END) AS bpnt,
                    SUM(CASE WHEN bansosType IS NULL OR bansosType='' OR bansosType='Tidak Ada' THEN 0 ELSE 1 END) AS total
             FROM penduduk GROUP BY dusun ORDER BY dusun"
        )->fetchAll();
        $non_penerima_kurangmampu = $pdo->query(
            "SELECT nik,nama,dusun,rt,rw,pekerjaan
             FROM penduduk
             WHERE klasifikasiSosial='Kurang Mampu'
               AND (bansosType IS NULL OR bansosType='' OR bansosType='Tidak Ada')
             ORDER BY dusun,nama"
        )->fetchAll();
    } catch (PDOException $e) {}
}

// Metadata per role (untuk hero + panel)
$role_meta = [
    'warga'    => ['title'=>'Portal Verifikasi Penerima Bantuan Sosial','sub'=>'Transparansi penyaluran bantuan sosial pemerintah (PKH, BPNT, BLT Dana Desa) berbasis basis data kependudukan Negeri Latuhalat.','badge'=>'Akses Publik / Warga','tone'=>'from-brand-dark to-brand-medium'],
    'sekdes'   => ['title'=>'Dashboard Bansos — Sekretaris Negeri (Sekdes)','sub'=>'Tinjau dan verifikasi kepesertaan bantuan sosial warga sebelum diajukan ke Raja Negeri.','badge'=>'Panel Sekdes','tone'=>'from-amber-700 to-orange-800'],
    'admin'    => ['title'=>'Manajemen Bansos — Administrator','sub'=>'Kontrol penuh data penerima bantuan sosial, klasifikasi warga, serta ekspor laporan.','badge'=>'Panel Administrator','tone'=>'from-rose-800 to-red-900'],
    'operator' => ['title'=>'Input Data Bansos — Operator Negeri','sub'=>'Pembaharuan harian data penerima bantuan sosial, entri NIK baru, dan perbaikan status kepesertaan.','badge'=>'Panel Operator','tone'=>'from-emerald-700 to-teal-800'],
];
$rk = $is_admin ? 'admin' : ($is_sekdes ? 'sekdes' : ($is_operator ? 'operator' : 'warga'));
$m  = $role_meta[$rk];
?>

<!-- Hero -->
<div class="bg-gradient-to-r <?php echo $m['tone']; ?> py-14 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-3">
        <span class="inline-block px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[10px] font-bold uppercase tracking-widest text-brand-gold"><?php echo h($m['badge']); ?><?php if($__name): ?> · <?php echo h($__name); ?><?php endif; ?></span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white"><?php echo h($m['title']); ?></h1>
        <p class="text-xs sm:text-sm text-slate-200 max-w-3xl leading-relaxed"><?php echo h($m['sub']); ?></p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

    <!-- Stats (dilihat semua role) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-150/70 shadow-sm text-center"><span class="block text-xl font-black text-slate-800"><?php echo h($total_kurang_mampu); ?></span><span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mt-1">Klasifikasi Kurang Mampu</span></div>
        <div class="bg-white rounded-2xl p-4 border border-slate-150/70 shadow-sm text-center"><span class="block text-xl font-black text-brand-teal"><?php echo h($total_penerima); ?></span><span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mt-1">Total Penerima Bansos</span></div>
        <div class="bg-white rounded-2xl p-4 border border-slate-150/70 shadow-sm text-center border-l-4 border-l-brand-blue"><span class="block text-xl font-black text-brand-medium"><?php echo h($total_blt); ?></span><span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mt-1">BLT Dana Desa</span></div>
        <div class="bg-white rounded-2xl p-4 border border-slate-150/70 shadow-sm text-center border-l-4 border-l-rose-500"><span class="block text-xl font-black text-rose-600"><?php echo h($total_pkh); ?></span><span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mt-1">Program Keluarga Harapan</span></div>
        <div class="bg-white rounded-2xl p-4 border border-slate-150/70 shadow-sm text-center border-l-4 border-l-amber-500"><span class="block text-xl font-black text-amber-600"><?php echo h($total_bpnt); ?></span><span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mt-1">Bantuan Sembako BPNT</span></div>
    </div>

<?php if (!$is_staff): /* ======== VIEW: WARGA / PUBLIK ======== */ ?>

    <div class="max-w-xl mx-auto space-y-8">
        <div class="bg-white rounded-3xl border border-slate-150 shadow-xl p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-1.5">
                <div class="w-12 h-12 bg-teal-50 text-brand-teal rounded-2xl flex items-center justify-center mx-auto mb-2"><i data-lucide="shield-check" class="w-6 h-6"></i></div>
                <h3 class="font-extrabold text-slate-800 text-sm">Verifikasi NIK KPM Bansos</h3>
                <p class="text-[11px] text-slate-400 leading-normal max-w-sm mx-auto">Ketikkan 16 digit Nomor Induk Kependudukan (NIK) Anda untuk melihat kepesertaan jaminan bantuan sosial secara langsung.</p>
            </div>
            <form action="bansos.php" method="POST" class="space-y-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600">Nomor Induk Kependudukan (NIK)</label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5"><i data-lucide="credit-card" class="w-4 h-4 text-slate-400"></i></span>
                            <input type="text" name="nik" required maxLength="16" pattern="[0-9]{16}" placeholder="Contoh: 8171011503850001" value="<?php echo h($nik_query); ?>" class="w-full pl-10 pr-4 py-3 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue font-mono font-bold text-slate-700 tracking-wider">
                        </div>
                        <button type="submit" class="px-5 py-3 bg-brand-medium hover:bg-brand-dark text-white text-xs font-extrabold rounded-xl transition-all shadow-md flex items-center gap-1.5 shrink-0"><i data-lucide="search" class="w-3.5 h-3.5"></i><span>Cari NIK</span></button>
                    </div>
                </div>
            </form>

            <?php if ($searched): ?>
                <div class="p-5 rounded-2xl border text-xs space-y-4 <?php echo $bansos_result ? 'bg-slate-50 border-slate-200' : 'bg-rose-50/50 border-rose-100'; ?>">
                    <?php if ($bansos_result): ?>
                        <div class="flex items-center gap-3 border-b border-slate-200/60 pb-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0"><i data-lucide="user-check" class="w-4 h-4"></i></div>
                            <div><h4 class="font-black text-slate-800 text-sm leading-tight"><?php echo h($bansos_result['nama']); ?></h4><p class="text-[10px] text-slate-400 mt-0.5">NIK Terdaftar: <?php echo h($bansos_result['nik']); ?></p></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-[11px] font-semibold text-slate-600">
                            <div><span class="text-slate-400 block text-[10px]">Tempat/Tgl Lahir</span><span class="text-slate-800 font-bold block mt-0.5"><?php echo h($bansos_result['tempatLahir']); ?>, <?php echo h($bansos_result['tanggalLahir']); ?></span></div>
                            <div><span class="text-slate-400 block text-[10px]">Wilayah / Dusun</span><span class="text-slate-800 font-bold block mt-0.5"><?php echo h($bansos_result['dusun']); ?> (RT <?php echo h($bansos_result['rt']); ?>/RW <?php echo h($bansos_result['rw']); ?>)</span></div>
                            <div><span class="text-slate-400 block text-[10px]">Pekerjaan Utama</span><span class="text-slate-800 font-bold block mt-0.5"><?php echo h($bansos_result['pekerjaan']); ?></span></div>
                            <div><span class="text-slate-400 block text-[10px]">Klasifikasi Kemampuan</span><span class="inline-block px-2 py-0.5 rounded text-[9px] font-black uppercase mt-1 <?php echo $bansos_result['klasifikasiSosial']==='Mampu' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'; ?>"><?php echo h($bansos_result['klasifikasiSosial']); ?></span></div>
                        </div>
                        <div class="p-4 rounded-xl border mt-2 <?php echo $bansos_result['bansosType'] !== 'Tidak Ada' ? 'bg-emerald-50/50 border-emerald-100' : 'bg-slate-100 border-slate-200'; ?>">
                            <span class="text-[9px] font-extrabold text-slate-400 block uppercase tracking-wider">Status &amp; Kepesertaan Bansos</span>
                            <?php if ($bansos_result['bansosType'] !== 'Tidak Ada' && !empty($bansos_result['bansosType'])): ?>
                                <span class="text-sm font-black text-emerald-800 block mt-1"><?php echo h($bansos_result['bansosType']); ?></span>
                                <p class="text-[10px] text-emerald-600 font-semibold mt-1">Anda berhak mendapatkan bantuan berkala sesuai dengan jadwal dinas sosial.</p>
                            <?php else: ?>
                                <span class="text-sm font-black text-slate-500 block mt-1">Tidak Ada Bansos Terdaftar</span>
                                <p class="text-[10px] text-slate-400 font-semibold mt-1">Data Anda tidak tercatat sebagai penerima bantuan sosial saat ini.</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 space-y-2">
                            <i data-lucide="help-circle" class="w-8 h-8 text-rose-500 mx-auto"></i>
                            <h4 class="font-extrabold text-rose-800 text-sm">NIK Tidak Ditemukan</h4>
                            <p class="text-[11px] text-rose-600 leading-normal max-w-xs mx-auto">NIK <span class="font-mono font-black"><?php echo h($nik_query); ?></span> tidak terdaftar di basis data kependudukan Negeri Latuhalat. Silakan periksa kembali ketikan Anda atau laporkan ke operator kantor negeri.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php else: /* ======== VIEW: STAFF (Sekdes / Admin / Operator) ======== */ ?>

    <!-- Toolbar aksi per role -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h3 class="font-extrabold text-slate-800 text-sm">Aksi <?php echo h($m['badge']); ?></h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                <?php if($is_sekdes): ?>Tinjau daftar penerima &amp; kandidat kurang mampu, lalu ajukan verifikasi.
                <?php elseif($is_admin): ?>Kelola data penerima secara penuh, atur klasifikasi &amp; ekspor laporan.
                <?php else: ?>Perbarui data penerima, entri NIK baru, dan koreksi status bansos harian.
                <?php endif; ?>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if($is_admin): ?>
                <a href="admin/manage.php?table=penduduk" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow inline-flex items-center gap-2"><i data-lucide="database" class="w-3.5 h-3.5"></i> Kelola Data Penduduk</a>
                <a href="admin/manage.php?table=users" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold shadow inline-flex items-center gap-2"><i data-lucide="users" class="w-3.5 h-3.5"></i> Manajemen User</a>
            <?php elseif($is_sekdes): ?>
                <a href="admin/manage.php?table=penduduk" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow inline-flex items-center gap-2"><i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i> Tinjau Data Penduduk</a>
                <a href="#kurang-mampu" class="px-4 py-2 rounded-xl bg-white border border-amber-300 text-amber-700 text-xs font-bold shadow-sm inline-flex items-center gap-2"><i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> Kandidat Belum Menerima</a>
            <?php elseif($is_operator): ?>
                <a href="admin/manage.php?table=penduduk&action=add" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow inline-flex items-center gap-2"><i data-lucide="plus-circle" class="w-3.5 h-3.5"></i> Tambah Data Warga</a>
                <a href="admin/manage.php?table=penduduk" class="px-4 py-2 rounded-xl bg-white border border-emerald-300 text-emerald-700 text-xs font-bold shadow-sm inline-flex items-center gap-2"><i data-lucide="pencil" class="w-3.5 h-3.5"></i> Perbarui Bansos</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Rekap per Dusun -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm">Rekapitulasi Penerima per Dusun</h3>
                <p class="text-[11px] text-slate-500">Distribusi BLT, PKH, dan BPNT di seluruh wilayah Negeri Latuhalat.</p>
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider"><?php echo count($per_dusun); ?> dusun</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                    <tr><th class="text-left px-4 py-2">Dusun</th><th class="px-3 py-2">BLT</th><th class="px-3 py-2">PKH</th><th class="px-3 py-2">BPNT</th><th class="px-3 py-2">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(!$per_dusun): ?>
                        <tr><td colspan="5" class="text-center py-6 text-slate-400 italic">Belum ada data.</td></tr>
                    <?php else: foreach($per_dusun as $d): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2.5 font-bold text-slate-700"><?php echo h($d['dusun']); ?></td>
                            <td class="px-3 py-2.5 text-center font-black text-brand-medium"><?php echo (int)$d['blt']; ?></td>
                            <td class="px-3 py-2.5 text-center font-black text-rose-600"><?php echo (int)$d['pkh']; ?></td>
                            <td class="px-3 py-2.5 text-center font-black text-amber-600"><?php echo (int)$d['bpnt']; ?></td>
                            <td class="px-3 py-2.5 text-center font-black text-slate-800"><?php echo (int)$d['total']; ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daftar Penerima -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm">Daftar Penerima Bantuan Sosial</h3>
                <p class="text-[11px] text-slate-500">
                    <?php if($is_admin): ?>Klik NIK untuk memodifikasi data melalui panel penduduk.
                    <?php elseif($is_sekdes): ?>Data siap ditinjau untuk verifikasi kepesertaan.
                    <?php else: ?>Perbarui atau koreksi entri jika terdapat perubahan status.
                    <?php endif; ?>
                </p>
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider"><?php echo count($penerima_rows); ?> KPM</span>
        </div>
        <div class="overflow-x-auto max-h-[520px]">
            <table class="w-full text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] sticky top-0">
                    <tr>
                        <th class="text-left px-4 py-2">NIK</th>
                        <th class="text-left px-3 py-2">Nama</th>
                        <th class="text-left px-3 py-2">Dusun / RT-RW</th>
                        <th class="text-left px-3 py-2">Pekerjaan</th>
                        <th class="text-left px-3 py-2">Klasifikasi</th>
                        <th class="text-left px-3 py-2">Jenis Bansos</th>
                        <?php if($is_admin || $is_operator): ?><th class="px-3 py-2">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(!$penerima_rows): ?>
                        <tr><td colspan="7" class="text-center py-6 text-slate-400 italic">Belum ada penerima tercatat.</td></tr>
                    <?php else: foreach($penerima_rows as $p): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2 font-mono text-[11px] text-slate-700"><?php echo h($p['nik']); ?></td>
                            <td class="px-3 py-2 font-bold text-slate-800"><?php echo h($p['nama']); ?></td>
                            <td class="px-3 py-2 text-slate-600"><?php echo h($p['dusun']); ?> · <?php echo h($p['rt']); ?>/<?php echo h($p['rw']); ?></td>
                            <td class="px-3 py-2 text-slate-600"><?php echo h($p['pekerjaan']); ?></td>
                            <td class="px-3 py-2"><span class="px-2 py-0.5 rounded text-[9px] font-black uppercase <?php echo $p['klasifikasiSosial']==='Mampu' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'; ?>"><?php echo h($p['klasifikasiSosial']); ?></span></td>
                            <td class="px-3 py-2"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-brand-teal"><?php echo h($p['bansosType']); ?></span></td>
                            <?php if($is_admin || $is_operator): ?>
                                <td class="px-3 py-2 text-center"><a href="admin/manage.php?table=penduduk" class="text-[10px] font-bold text-brand-medium hover:underline">Edit</a></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($is_sekdes || $is_admin): ?>
    <!-- Kandidat kurang mampu belum menerima (khusus Sekdes/Admin) -->
    <div id="kurang-mampu" class="bg-white rounded-2xl border border-amber-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-amber-100 bg-amber-50/50">
            <h3 class="font-extrabold text-amber-800 text-sm flex items-center gap-2"><i data-lucide="alert-triangle" class="w-4 h-4"></i> Warga Kurang Mampu Belum Terdaftar Bansos</h3>
            <p class="text-[11px] text-amber-700/80">Kandidat untuk diajukan sebagai penerima berikutnya.</p>
        </div>
        <div class="overflow-x-auto max-h-[420px]">
            <table class="w-full text-xs">
                <thead class="bg-amber-50 text-amber-700 uppercase text-[10px] sticky top-0">
                    <tr><th class="text-left px-4 py-2">NIK</th><th class="text-left px-3 py-2">Nama</th><th class="text-left px-3 py-2">Dusun</th><th class="text-left px-3 py-2">Pekerjaan</th></tr>
                </thead>
                <tbody class="divide-y divide-amber-50">
                    <?php if(!$non_penerima_kurangmampu): ?>
                        <tr><td colspan="4" class="text-center py-6 text-slate-400 italic">Seluruh warga kurang mampu sudah terdaftar sebagai penerima.</td></tr>
                    <?php else: foreach($non_penerima_kurangmampu as $p): ?>
                        <tr class="hover:bg-amber-50/40">
                            <td class="px-4 py-2 font-mono text-[11px] text-slate-700"><?php echo h($p['nik']); ?></td>
                            <td class="px-3 py-2 font-bold text-slate-800"><?php echo h($p['nama']); ?></td>
                            <td class="px-3 py-2 text-slate-600"><?php echo h($p['dusun']); ?> · <?php echo h($p['rt']); ?>/<?php echo h($p['rw']); ?></td>
                            <td class="px-3 py-2 text-slate-600"><?php echo h($p['pekerjaan']); ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
