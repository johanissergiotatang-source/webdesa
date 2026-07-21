<?php
$page_title = "Saniri Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$rows = $pdo->query("SELECT s.*, so.nama AS soa_nama FROM saniri s LEFT JOIN soa so ON so.id=s.soa_id WHERE s.deleted_at IS NULL AND s.status='Aktif' ORDER BY FIELD(s.jabatan,'Ketua Saniri Negeri','Wakil Ketua Saniri','Sekretaris Saniri','Anggota Saniri'), s.nama")->fetchAll();
$soaList = $pdo->query("SELECT * FROM soa WHERE deleted_at IS NULL ORDER BY nama")->fetchAll();
?>
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold">
  <div class="max-w-6xl mx-auto">
    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold bg-brand-gold text-brand-dark uppercase tracking-widest">Lembaga Musyawarah Adat</span>
    <h1 class="text-3xl sm:text-5xl font-extrabold font-display mt-3">Saniri Negeri Latuhalat</h1>
    <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-2xl">Perwakilan Soa/marga pendiri Negeri yang mengawasi, mengesahkan peraturan, dan menjaga kearifan adat.</p>
  </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-14">

  <section>
    <h2 class="font-display text-2xl text-brand-dark mb-6 border-b-2 border-brand-gold pb-2 inline-block">Anggota Aktif</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach($rows as $r): ?>
      <div class="bg-white rounded-3xl p-5 shadow border border-slate-100 hover:shadow-lg transition">
        <div class="flex items-center gap-4">
          <?php if(!empty($r['foto'])): ?>
            <img src="<?=UPLOAD_URL.h($r['foto'])?>" class="w-16 h-16 rounded-2xl object-cover border-2 border-brand-gold">
          <?php else: ?>
            <div class="w-16 h-16 rounded-2xl bg-brand-dark text-white flex items-center justify-center font-extrabold text-lg"><?=h(strtoupper(substr($r['nama'],0,1)))?></div>
          <?php endif; ?>
          <div class="min-w-0 flex-1">
            <p class="font-bold text-slate-900 truncate"><?=h($r['nama'])?></p>
            <p class="text-[11px] font-bold text-brand-orange uppercase tracking-wider"><?=h($r['jabatan'])?></p>
            <?php if($r['soa_nama']): ?><p class="text-[10px] text-slate-500 mt-0.5"><?=h($r['soa_nama'])?></p><?php endif; ?>
          </div>
        </div>
        <?php if($r['komisi']): ?><p class="text-[11px] text-slate-500 mt-3"><i data-lucide="briefcase" class="inline w-3 h-3"></i> <?=h($r['komisi'])?></p><?php endif; ?>
        <?php if($r['biodata']): ?><p class="text-[11px] text-slate-600 mt-2 leading-relaxed line-clamp-3"><?=h($r['biodata'])?></p><?php endif; ?>
        <?php if(!empty($r['sk_pengangkatan'])): ?>
          <a target="_blank" href="<?=UPLOAD_URL.h($r['sk_pengangkatan'])?>" class="mt-3 inline-flex items-center gap-1 text-[10px] font-bold text-brand-dark hover:text-brand-orange"><i data-lucide="file-badge" class="w-3 h-3"></i> Lihat SK Pengangkatan</a>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
      <?php if(!$rows): ?><p class="text-xs italic text-slate-400 col-span-full text-center py-6">Belum ada anggota Saniri terdaftar.</p><?php endif; ?>
    </div>
  </section>

  <section class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 p-8 rounded-3xl">
    <h2 class="font-display text-2xl text-brand-dark mb-6 border-b-2 border-brand-gold pb-2 inline-block">Soa (Marga Pendiri Negeri)</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach($soaList as $s): ?>
      <div class="p-4 bg-white rounded-2xl border border-amber-100 shadow-sm text-center">
        <div class="w-10 h-10 mx-auto rounded-full bg-brand-gold text-brand-dark flex items-center justify-center mb-2"><i data-lucide="landmark" class="w-5 h-5"></i></div>
        <p class="font-black text-sm text-amber-900"><?=h($s['nama'])?></p>
        <?php if($s['kepala_soa']): ?><p class="text-[10px] text-slate-500 mt-1"><?=h($s['kepala_soa'])?></p><?php endif; ?>
        <?php if($s['deskripsi']): ?><p class="text-[10px] text-slate-600 mt-2"><?=h($s['deskripsi'])?></p><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?>
