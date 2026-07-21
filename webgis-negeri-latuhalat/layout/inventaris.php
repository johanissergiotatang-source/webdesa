<?php
$page_title = "Inventaris Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil inventaris dari database
try {
    $stmt = $pdo->query("SELECT * FROM inventaris ORDER BY namaBarang ASC, id ASC");
    $inventaris_items = $stmt->fetchAll();
    
    // Grouping count conditions
    $total_items = count($inventaris_items);
    $kondisi_baik = 0;
    $kondisi_rusak = 0;
    foreach ($inventaris_items as $item) {
        $kondisi = $item['kondisi'] ?? $item['kondisi_barang'] ?? 'Baik';
        if (strtolower($kondisi) == 'baik') {
            $kondisi_baik++;
        } else {
            $kondisi_rusak++;
        }
    }

} catch (PDOException $e) {
    $inventaris_items = [];
    $total_items = 0;
    $kondisi_baik = 0;
    $kondisi_rusak = 0;
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Inventaris Aset Desa (Logistik)
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Daftar lengkap inventarisasi aset sarana perkantoran, peralatan elektronik, kendaraan dinas, serta perlengkapan operasional Kantor Pemerintah Negeri Latuhalat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    
    <!-- Mini Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center">
            <span class="block text-2xl font-black text-brand-dark"><?php echo $total_items; ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Total Jenis Aset</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center">
            <span class="block text-2xl font-black text-emerald-600"><?php echo $kondisi_baik; ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Kondisi Layak (Baik)</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm text-center">
            <span class="block text-2xl font-black text-rose-600"><?php echo $kondisi_rusak; ?></span>
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">Rusak / Perlu Servis</span>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-md flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="font-extrabold text-slate-800 text-sm">Cari Inventaris Barang</h3>
            <p class="text-[11px] text-slate-400">Gunakan kotak penelusuran untuk menemukan barang dan kode registrasi</p>
        </div>
        <div class="relative w-full sm:w-80">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
            </span>
            <input type="text" id="inventarisSearchInput" placeholder="Cari nama barang atau kode..." 
                   class="w-full pl-9 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs" id="tabelInventaris">
                <thead class="bg-slate-50/75 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-4 px-6">Kode Registrasi</th>
                        <th class="py-4 px-6">Nama Aset / Barang</th>
                        <th class="py-4 px-6 text-center">Volume / Jumlah</th>
                        <th class="py-4 px-6">Kondisi</th>
                        <th class="py-4 px-6">Tahun Pembelian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if (empty($inventaris_items)): ?>
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 italic">Belum ada data barang diisi ke inventaris.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inventaris_items as $item): ?>
                            <?php 
                            $kode = $item['kodeBarang'] ?? $item['kode_barang'] ?? '-';
                            $nama = $item['namaBarang'] ?? $item['nama_barang'] ?? 'Barang';
                            $jumlah = $item['jumlah'] ?? 0;
                            $kondisi = $item['kondisi'] ?? $item['kondisi_barang'] ?? 'Baik';
                            $tahun = $item['tahunPerolehan'] ?? $item['tahun_perolehan'] ?? '-';
                            ?>
                            <tr class="hover:bg-slate-50/50 transition-colors inventaris-row">
                                <td class="py-4 px-6 font-mono font-bold text-slate-400 code-col"><?php echo h($kode); ?></td>
                                <td class="py-4 px-6 font-extrabold text-slate-800 name-col"><?php echo h($nama); ?></td>
                                <td class="py-4 px-6 text-center font-bold text-slate-700"><?php echo h($jumlah); ?> Unit</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase <?php echo strtolower($kondisi) === 'baik' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-100'; ?>">
                                        <?php echo h($kondisi); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-500 font-semibold"><?php echo h($tahun); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('inventarisSearchInput');
    const tableRows = document.querySelectorAll('.inventaris-row');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            tableRows.forEach(row => {
                const code = row.querySelector('.code-col').textContent.toLowerCase();
                const name = row.querySelector('.name-col').textContent.toLowerCase();
                if (code.includes(query) || name.includes(query)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
