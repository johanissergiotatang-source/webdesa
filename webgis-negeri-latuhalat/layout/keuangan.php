<?php
$page_title = "Transparansi Keuangan";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data keuangan
try {
    // Ambil tahun-tahun yang tersedia
    $stmt = $pdo->query("SELECT DISTINCT tahun FROM keuangan ORDER BY tahun DESC");
    $tahun_list = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Tentukan tahun aktif (default tahun terbaru)
    $tahun_aktif = isset($_GET['tahun']) ? intval($_GET['tahun']) : ($tahun_list ? intval($tahun_list[0]) : date('Y'));

    // Ambil rekapitulasi Pendapatan & Belanja untuk tahun aktif
    $stmt = $pdo->prepare("SELECT * FROM keuangan WHERE tahun = ?");
    $stmt->execute([$tahun_aktif]);
    $keuangan_items = $stmt->fetchAll();

    // Hitung total pendapatan & belanja
    $total_pendapatan = 0;
    $total_belanja = 0;

    $pendapatan_chart_data = [];
    $belanja_chart_data = [];

    foreach ($keuangan_items as $item) {
        if ($item['jenis'] === 'Pendapatan') {
            $total_pendapatan += floatval($item['jumlah']);
            $kat = $item['kategori'] ?: 'Lainnya';
            $pendapatan_chart_data[$kat] = ($pendapatan_chart_data[$kat] ?? 0) + floatval($item['jumlah']);
        } elseif ($item['jenis'] === 'Belanja') {
            $total_belanja += floatval($item['jumlah']);
            $kat = $item['kategori'] ?: 'Lainnya';
            $belanja_chart_data[$kat] = ($belanja_chart_data[$kat] ?? 0) + floatval($item['jumlah']);
        }
    }

    $surplus = $total_pendapatan - $total_belanja;

} catch (PDOException $e) {
    $tahun_aktif = date('Y');
    $tahun_list = [$tahun_aktif];
    $keuangan_items = [];
    $total_pendapatan = 0;
    $total_belanja = 0;
    $surplus = 0;
    $pendapatan_chart_data = [];
    $belanja_chart_data = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Transparansi APB Negeri
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Wujud komitmen keterbukaan informasi publik Pemerintah Negeri Latuhalat dalam pengelolaan Anggaran Pendapatan & Belanja (APB) Negeri.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    
    <!-- Filter Tahun -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-md flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="font-extrabold text-sm text-slate-800">Tahun Anggaran APB Negeri</h3>
            <p class="text-[11px] text-slate-400">Silakan pilih tahun untuk meninjau rincian anggaran</p>
        </div>
        <div class="flex gap-2">
            <?php foreach ($tahun_list as $t): ?>
                <a href="?tahun=<?php echo $t; ?>" 
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition-all <?php echo $tahun_aktif == $t ? 'bg-brand-dark text-white border-brand-dark shadow-md' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'; ?>">
                    TA <?php echo $t; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Ringkasan Nilai Card Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Pendapatan -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md flex items-center space-x-5">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="trending-up" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Total Pendapatan</span>
                <span class="text-xl sm:text-2xl font-black text-emerald-600 mt-1 block"><?php echo formatRupiah($total_pendapatan); ?></span>
            </div>
        </div>

        <!-- Belanja -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md flex items-center space-x-5">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="trending-down" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Total Belanja</span>
                <span class="text-xl sm:text-2xl font-black text-rose-600 mt-1 block"><?php echo formatRupiah($total_belanja); ?></span>
            </div>
        </div>

        <!-- Surplus/Silpa -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md flex items-center space-x-5">
            <div class="w-12 h-12 rounded-2xl <?php echo $surplus >= 0 ? 'bg-teal-50 text-teal-600' : 'bg-amber-50 text-amber-600'; ?> flex items-center justify-center shrink-0">
                <i data-lucide="activity" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Surplus / Defisit</span>
                <span class="text-xl sm:text-2xl font-black <?php echo $surplus >= 0 ? 'text-teal-600' : 'text-amber-600'; ?> mt-1 block"><?php echo formatRupiah($surplus); ?></span>
            </div>
        </div>
    </div>

    <!-- Grafik Visual Chart.js -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Chart Pendapatan -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-xl space-y-6">
            <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center">
                <i data-lucide="pie-chart" class="w-4.5 h-4.5 mr-2 text-emerald-500"></i> Proporsi Pendapatan
            </h3>
            <div class="relative min-h-[300px] flex items-center justify-center">
                <?php if (empty($pendapatan_chart_data)): ?>
                    <p class="text-xs text-slate-400 italic">Data kosong</p>
                <?php else: ?>
                    <canvas id="chartPendapatan" class="max-h-[300px]"></canvas>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chart Belanja -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-xl space-y-6">
            <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center">
                <i data-lucide="bar-chart-2" class="w-4.5 h-4.5 mr-2 text-rose-500"></i> Distribusi Sektor Belanja
            </h3>
            <div class="relative min-h-[300px] flex items-center justify-center">
                <?php if (empty($belanja_chart_data)): ?>
                    <p class="text-xs text-slate-400 italic">Data kosong</p>
                <?php else: ?>
                    <canvas id="chartBelanja" class="max-h-[300px]"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Rincian Tabel Anggaran -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden space-y-4">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-slate-800 text-base">Rincian APB Negeri TA <?php echo $tahun_aktif; ?></h3>
                <p class="text-[11px] text-slate-400">Rincian lengkap pos penerimaan dan rencana pembiayaan</p>
            </div>
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                </span>
                <input type="text" id="filterKeuanganInput" placeholder="Cari pos anggaran..." 
                       class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs" id="tabelKeuangan">
                <thead class="bg-slate-50/75 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-4 px-6">Jenis</th>
                        <th class="py-4 px-6">Kategori Sektor</th>
                        <th class="py-4 px-6">Uraian / Keterangan</th>
                        <th class="py-4 px-6 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if (empty($keuangan_items)): ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 italic">Belum ada rincian anggaran yang diisikan untuk tahun ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($keuangan_items as $item): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors pos-anggaran-row">
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase <?php echo $item['jenis'] === 'Pendapatan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-100'; ?>">
                                        <?php echo h($item['jenis']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-800 sector-col"><?php echo h($item['kategori']); ?></td>
                                <td class="py-4 px-6 text-slate-500 desc-col"><?php echo h($item['keterangan'] ?? $item['rincian'] ?? '-'); ?></td>
                                <td class="py-4 px-6 text-right font-mono font-bold text-slate-800"><?php echo formatRupiah($item['jumlah']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Inisialisasi Chart.js jika data tersedia -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Filter Table
    const filterInput = document.getElementById('filterKeuanganInput');
    const tableRows = document.querySelectorAll('.pos-anggaran-row');

    if (filterInput) {
        filterInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            tableRows.forEach(row => {
                const sector = row.querySelector('.sector-col').textContent.toLowerCase();
                const desc = row.querySelector('.desc-col').textContent.toLowerCase();
                if (sector.includes(query) || desc.includes(query)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        });
    }

    // Chart Pendapatan
    <?php if (!empty($pendapatan_chart_data)): ?>
        const ctxP = document.getElementById('chartPendapatan').getContext('2d');
        new Chart(ctxP, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_serialize(array_keys($pendapatan_chart_data)); ?>,
                datasets: [{
                    data: <?php echo json_serialize(array_values($pendapatan_chart_data)); ?>,
                    backgroundColor: ['#10b981', '#059669', '#34d399', '#6ee7b7', '#a7f3d0', '#ecfdf5'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 10, weight: 'bold' },
                            padding: 15
                        }
                    }
                }
            }
        });
    <?php endif; ?>

    // Chart Belanja
    <?php if (!empty($belanja_chart_data)): ?>
        const ctxB = document.getElementById('chartBelanja').getContext('2d');
        new Chart(ctxB, {
            type: 'bar',
            data: {
                labels: <?php echo json_serialize(array_keys($belanja_chart_data)); ?>,
                datasets: [{
                    label: 'Belanja (Rupiah)',
                    data: <?php echo json_serialize(array_values($belanja_chart_data)); ?>,
                    backgroundColor: '#f43f5e',
                    borderRadius: 8,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 9, weight: 'bold' }
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 9, weight: 'bold' }
                        }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    <?php endif; ?>
});

// Helper serialize php-js
<?php
function json_serialize($data) {
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}
?>
</script>

<?php include 'includes/footer.php'; ?>
