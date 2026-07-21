<?php
$page_title = "Raja Negeri";
require_once 'config/config.php';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$raja = $pdo->query("SELECT * FROM raja_negeri WHERE deleted_at IS NULL AND status='Aktif' ORDER BY id DESC LIMIT 1")->fetch();
$riwayat = $pdo->query("SELECT * FROM raja_riwayat ORDER BY masa_jabatan_mulai DESC")->fetchAll();
?>
<div class="bg-gradient-to-r from-brand-dark to-brand-medium py-16 px-4 sm:px-6 lg:px-8 text-white border-b-4 border-brand-gold">
  <div class="max-w-6xl mx-auto">
    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold bg-brand-gold text-brand-dark uppercase tracking-widest">Kepala Pemerintah Negeri</span>
    <h1 class="text-3xl sm:text-5xl font-extrabold font-display mt-3">Raja Negeri Latuhalat</h1>
    <p class="text-xs sm:text-sm text-slate-300 mt-2">Pemimpin adat dan pemerintahan yang mengemban amanah Negeri Latuhalat.</p>
  </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
<?php if(!$raja): ?>
  <div class="p-6 bg-yellow-50 border border-yellow-200 rounded-2xl text-yellow-800 text-sm">Profil Raja belum dilengkapi. Silakan diisi melalui panel Admin.</div>
<?php else: ?>
  <div class="grid md:grid-cols-3 gap-8 items-start bg-white rounded-3xl p-8 shadow-xl border border-slate-100">
    <div class="md:col-span-1 text-center">
      <?php if(!empty($raja['foto'])): ?>
        <img src="<?=UPLOAD_URL.h($raja['foto'])?>" class="w-full aspect-square rounded-2xl object-cover shadow-lg border-4 border-brand-gold">
      <?php else: ?>
        <div class="w-full aspect-square rounded-2xl bg-brand-dark text-brand-gold flex items-center justify-center text-6xl"><i data-lucide="crown"></i></div>
      <?php endif; ?>
      <?php if(!empty($raja['sk_pengangkatan'])): ?>
        <a target="_blank" href="<?=UPLOAD_URL.h($raja['sk_pengangkatan'])?>" class="mt-4 inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-brand-dark text-white text-xs font-bold hover:bg-brand-medium"><i data-lucide="file-badge" class="w-4 h-4 text-brand-gold"></i>Unduh SK</a>
      <?php endif; ?>
    </div>
    <div class="md:col-span-2 space-y-4">
      <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-orange"><?=h($raja['gelar_adat']??'Raja Negeri')?></span>
      <h2 class="font-display text-3xl font-extrabold text-slate-900"><?=h($raja['nama'])?></h2>
      <p class="text-xs text-slate-500"><i data-lucide="calendar" class="inline w-3 h-3"></i> Masa Jabatan <?=h($raja['masa_jabatan_mulai'])?> — <?=h($raja['masa_jabatan_akhir'])?></p>
      <div class="p-5 bg-brand-dark/5 border-l-4 border-brand-gold rounded-r-xl">
        <p class="text-sm text-slate-700 leading-relaxed italic">"<?=nl2br(h($raja['sambutan']))?>"</p>
      </div>
    </div>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-3xl p-6 shadow border border-slate-100">
      <h3 class="font-display text-xl text-brand-dark mb-3 border-b-2 border-brand-gold pb-2 inline-block">Visi</h3>
      <p class="text-sm text-slate-700 leading-relaxed"><?=nl2br(h($raja['visi']))?></p>
    </div>
    <div class="bg-white rounded-3xl p-6 shadow border border-slate-100">
      <h3 class="font-display text-xl text-brand-dark mb-3 border-b-2 border-brand-gold pb-2 inline-block">Misi</h3>
      <p class="text-sm text-slate-700 leading-relaxed"><?=nl2br(h($raja['misi']))?></p>
    </div>
  </div>

  <?php if($raja['program_kerja']): ?>
  <div class="bg-white rounded-3xl p-6 shadow border border-slate-100">
    <h3 class="font-display text-xl text-brand-dark mb-3 border-b-2 border-brand-gold pb-2 inline-block">Program Kerja</h3>
    <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"><?=h($raja['program_kerja'])?></div>
  </div>
  <?php endif; ?>
<?php endif; ?>

  <div class="bg-gradient-to-r from-slate-50 to-white rounded-3xl p-8 border border-slate-100">
    <h3 class="font-display text-2xl text-brand-dark mb-6 border-b-2 border-brand-gold pb-2 inline-block">Silsilah Raja Negeri</h3>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach($riwayat as $r): ?>
      <div class="p-5 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center gap-3">
          <?php if(!empty($r['foto'])): ?><img src="<?=UPLOAD_URL.h($r['foto'])?>" class="w-12 h-12 rounded-xl object-cover"><?php else: ?><div class="w-12 h-12 rounded-xl bg-brand-dark text-brand-gold flex items-center justify-center"><i data-lucide="crown" class="w-5 h-5"></i></div><?php endif; ?>
          <div><p class="font-bold text-sm text-slate-900"><?=h($r['nama'])?></p><p class="text-[10px] text-slate-500"><?=h($r['masa_jabatan_mulai'])?> — <?=h($r['masa_jabatan_akhir']??'sekarang')?></p></div>
        </div>
        <?php if($r['catatan']): ?><p class="text-[11px] text-slate-600 mt-3 leading-relaxed"><?=h($r['catatan'])?></p><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if(!$riwayat): ?><p class="text-xs italic text-slate-400 col-span-full text-center py-6">Belum ada silsilah tercatat.</p><?php endif; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
