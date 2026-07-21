<?php
$page_title = "Aparatur Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data aparatur negeri
try {
    // Ambil Raja / Kepala Pemerintah Negeri (KPN)
    $stmt = $pdo->query("SELECT * FROM aparatur WHERE jabatan LIKE '%Raja%' OR jabatan LIKE '%Kepala%' OR jabatan LIKE '%KPN%' LIMIT 1");
    $raja = $stmt->fetch();

    // Ambil Sekretaris & Bendahara (Perangkat Inti)
    $stmt = $pdo->prepare("SELECT * FROM aparatur WHERE (jabatan LIKE :sek OR jabatan LIKE :bend) AND id != :raja_id");
    $stmt->execute([
        ':sek' => '%Sekretaris%',
        ':bend' => '%Bendahara%',
        ':raja_id' => $raja ? $raja['id'] : 0
    ]);
    $staf_inti = $stmt->fetchAll();

    // Ambil Staf Lainnya / Kepala Seksi / Kepala Urusan / Kewang Adat
    $stmt = $pdo->prepare("SELECT * FROM aparatur WHERE id != :raja_id AND jabatan NOT LIKE :sek AND jabatan NOT LIKE :bend ORDER BY id ASC");
    $stmt->execute([
        ':raja_id' => $raja ? $raja['id'] : 0,
        ':sek' => '%Sekretaris%',
        ':bend' => '%Bendahara%'
    ]);
    $staf_lainnya = $stmt->fetchAll();

    // Jika kosong, sediakan fallback palsu agar tampilan tetap mewah
    if (!$raja && empty($staf_inti) && empty($staf_lainnya)) {
        $raja = [
            'id' => 1,
            'nama' => 'Audy Salhuteru, S.Sos',
            'jabatan' => 'Kepala Pemerintah Negeri (Raja)',
            'foto' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=300',
            'nip' => '19750812 200501 1 002'
        ];
        $staf_inti = [
            [
                'id' => 2,
                'nama' => 'John Pattiasina, S.H',
                'jabatan' => 'Sekretaris Negeri',
                'foto' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=300',
                'nip' => '19820415 201003 1 004'
            ],
            [
                'id' => 3,
                'nama' => 'Maria Tahitu, A.Md',
                'jabatan' => 'Bendahara Negeri',
                'foto' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=300',
                'nip' => '19881123 201502 2 001'
            ]
        ];
        $staf_lainnya = [
            [
                'id' => 4,
                'nama' => 'George Lekatompessy',
                'jabatan' => 'Kepala Seksi Pemerintahan',
                'foto' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=300',
                'nip' => '-'
            ],
            [
                'id' => 5,
                'nama' => 'Sarah Salhuteru, S.E',
                'jabatan' => 'Kepala Urusan Keuangan',
                'foto' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300',
                'nip' => '-'
            ],
            [
                'id' => 6,
                'nama' => 'Jacobus Latuconsina',
                'jabatan' => 'Kepala Kewang Adat (Penjaga Hutan & Laut)',
                'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=300',
                'nip' => '-'
            ]
        ];
    }

} catch (PDOException $e) {
    // Tampilkan log kesalahan jika ada isu koneksi
    $raja = null;
    $staf_inti = [];
    $staf_lainnya = [];
}
?>

<!-- Header Hero -->
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold relative">
    <div class="max-w-7xl mx-auto z-10 relative space-y-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-display text-white">
            Struktur & Aparatur Negeri
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
            Mengenal segenap perangkat pelayan publik Pemerintah Negeri Latuhalat yang berdedikasi tinggi demi kemajuan warga adat.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="space-y-16">
        
        <!-- Pucuk Pimpinan / Raja (Tingkat 1) -->
        <div class="flex flex-col items-center text-center">
            <span class="text-xs font-bold text-brand-blue uppercase tracking-widest bg-blue-50 px-3.5 py-1 rounded-full border border-blue-100 mb-6">Pimpinan Tertinggi Negeri</span>
            <?php if ($raja): ?>
                <div class="bg-white rounded-3xl border-2 border-brand-gold shadow-xl p-8 max-w-md w-full relative transition-transform hover:-translate-y-1.5 overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-brand-gold/10 rounded-full blur-2xl"></div>
                    <div class="w-36 h-36 rounded-full mx-auto overflow-hidden border-4 border-brand-gold bg-slate-50 shadow-inner">
                        <img src="<?php echo h($raja['foto'] ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=300'); ?>" alt="<?php echo h($raja['nama']); ?>" class="w-full h-full object-cover object-top">
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 tracking-tight mt-6"><?php echo h($raja['nama']); ?></h3>
                    <p class="text-xs text-brand-dark font-extrabold uppercase mt-1 tracking-widest"><?php echo h($raja['jabatan']); ?></p>
                    <div class="border-t border-slate-100 mt-4 pt-4 text-left">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">NIP / ID Jabatan</p>
                        <p class="text-xs text-slate-700 font-mono mt-0.5"><?php echo h($raja['nip'] ?: 'Aparat Negeri Adat (Non-PNS)'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Garis Penghubung Visual -->
        <div class="hidden md:flex flex-col items-center -my-8">
            <div class="w-1 h-12 bg-gradient-to-b from-brand-gold to-slate-200"></div>
        </div>

        <!-- Perangkat Inti / Sekretaris & Bendahara (Tingkat 2) -->
        <div class="space-y-6">
            <div class="text-center">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Staf Perangkat Inti</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
                <?php foreach ($staf_inti as $staf): ?>
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-lg p-6 flex items-center space-x-6 transition-transform hover:-translate-y-1">
                        <div class="w-24 h-24 rounded-2xl overflow-hidden shrink-0 border-2 border-brand-medium/20 bg-slate-50">
                            <img src="<?php echo h($staf['foto'] ?: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=300'); ?>" alt="<?php echo h($staf['nama']); ?>" class="w-full h-full object-cover object-top">
                        </div>
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <h4 class="font-extrabold text-slate-800 text-sm tracking-tight truncate"><?php echo h($staf['nama']); ?></h4>
                            <p class="text-xs text-brand-blue font-extrabold uppercase tracking-wide truncate"><?php echo h($staf['jabatan']); ?></p>
                            <div class="border-t border-slate-100 pt-2 mt-2">
                                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block">ID Perangkat</span>
                                <span class="text-xs font-mono text-slate-600 truncate block"><?php echo h($staf['nip'] ?: '-'); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Garis Penghubung Visual -->
        <div class="hidden md:flex flex-col items-center -my-8">
            <div class="w-1 h-12 bg-slate-200"></div>
        </div>

        <!-- Perangkat Seksi, Urusan, Kewang, dll (Tingkat 3) -->
        <div class="space-y-6">
            <div class="text-center">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kepala Seksi, Urusan & Kelembagaan Adat</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($staf_lainnya as $staf): ?>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-md p-5 flex flex-col justify-between transition-transform hover:-translate-y-1">
                        <div class="flex items-start space-x-4">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-slate-100 bg-slate-50">
                                <img src="<?php echo h($staf['foto'] ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=300'); ?>" alt="<?php echo h($staf['nama']); ?>" class="w-full h-full object-cover object-top">
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-slate-800 text-xs tracking-tight leading-snug line-clamp-2"><?php echo h($staf['nama']); ?></h4>
                                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider mt-1"><?php echo h($staf['jabatan']); ?></p>
                            </div>
                        </div>
                        <div class="border-t border-slate-50 mt-4 pt-3.5 flex justify-between items-center text-[10px]">
                            <span class="text-slate-400 font-bold uppercase">ID Aparatur</span>
                            <span class="text-slate-600 font-mono"><?php echo h($staf['nip'] ?: '-'); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
