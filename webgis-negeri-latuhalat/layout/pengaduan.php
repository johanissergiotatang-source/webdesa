<?php
/**
 * PENGADUAN MASYARAKAT — form publik & submit handler.
 */
$page_title = "Pengaduan Masyarakat";
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/notifikasi.php';

$flash = null; $errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = "Sesi kadaluarsa, silakan muat ulang halaman.";
    } else {
        $nama     = sanitize_text($_POST['nama'] ?? '', 120);
        $no_hp    = sanitize_text($_POST['no_hp'] ?? '', 20);
        $alamat   = sanitize_text($_POST['alamat'] ?? '', 255);
        $kategori = sanitize_text($_POST['kategori'] ?? '', 80);
        $judul    = sanitize_text($_POST['judul'] ?? '', 200);
        $isi      = sanitize_text($_POST['isi'] ?? '', 5000);
        $lokasi   = sanitize_text($_POST['lokasi'] ?? '', 255);
        $lat      = is_numeric($_POST['latitude']  ?? null) ? (float)$_POST['latitude']  : null;
        $lng      = is_numeric($_POST['longitude'] ?? null) ? (float)$_POST['longitude'] : null;

        if (strlen($nama) < 3)      $errors[] = "Nama minimal 3 karakter.";
        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp)) $errors[] = "Nomor HP tidak valid.";
        if (!in_array($kategori, ['Infrastruktur','Kebersihan','Keamanan','Pelayanan','Sosial','Lainnya'], true))
            $errors[] = "Kategori tidak valid.";
        if (strlen($judul) < 5)     $errors[] = "Judul minimal 5 karakter.";
        if (strlen($isi) < 10)      $errors[] = "Isi pengaduan minimal 10 karakter.";

        $foto_rel = null;
        try {
            $up = handle_upload('foto', 'pengaduan',
                ['image/jpeg','image/png','image/webp'], ['jpg','jpeg','png','webp']);
            if ($up) $foto_rel = $up['rel'];
        } catch (Throwable $e) { $errors[] = "Foto: " . $e->getMessage(); }

        if (!$errors) {
            $tiket = generate_tiket();
            $pin   = strtoupper(bin2hex(random_bytes(3))); // ditampilkan sekali
            $stmt = $pdo->prepare("INSERT INTO pengaduan
                (tiket,nama,no_hp,alamat,kategori,judul,isi,foto,lokasi,latitude,longitude,pin,ip_address)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$tiket,$nama,$no_hp,$alamat,$kategori,$judul,$isi,
                $foto_rel,$lokasi,$lat,$lng,password_hash($pin, PASSWORD_DEFAULT), client_ip()]);
            // Notifikasi admin (in-app + email + WA hook) — non-blocking
            notify_new_pengaduan($pdo, compact('tiket','nama','no_hp','kategori','judul','isi'));
            $flash = ['tiket'=>$tiket, 'pin'=>$pin];
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-8">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-gold/20 text-brand-dark border border-brand-gold/40">
            <i data-lucide="megaphone" class="w-3.5 h-3.5 mr-1.5"></i> Layanan Publik
        </span>
        <h1 class="mt-3 font-display text-3xl sm:text-4xl font-extrabold text-brand-dark">Pengaduan Masyarakat</h1>
        <p class="mt-2 text-sm text-slate-500 max-w-2xl mx-auto">
            Sampaikan aspirasi, keluhan, atau laporan Anda. Setiap pengaduan akan mendapat <strong>nomor tiket</strong> untuk memantau statusnya.
        </p>
        <div class="mt-4">
            <a href="<?php echo BASE_URL; ?>cek_pengaduan.php" class="text-xs font-bold text-brand-blue hover:text-brand-dark underline">
                » Cek status pengaduan dengan nomor tiket
            </a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6 text-center mb-8 shadow">
            <i data-lucide="check-circle-2" class="w-12 h-12 text-emerald-600 mx-auto"></i>
            <h3 class="mt-3 font-extrabold text-emerald-800 text-lg">Pengaduan Berhasil Dikirim</h3>
            <p class="text-sm text-slate-600 mt-1">Simpan informasi berikut untuk melacak status pengaduan Anda:</p>
            <div class="mt-4 inline-block bg-white border border-emerald-200 rounded-xl px-6 py-4 text-left">
                <p class="text-[11px] uppercase text-slate-400 font-bold">Nomor Tiket</p>
                <p class="font-mono text-lg font-extrabold text-brand-dark tracking-wider"><?php echo h($flash['tiket']); ?></p>
                <p class="text-[11px] uppercase text-slate-400 font-bold mt-3">PIN Verifikasi</p>
                <p class="font-mono text-lg font-extrabold text-rose-600 tracking-widest"><?php echo h($flash['pin']); ?></p>
            </div>
            <p class="text-xs text-slate-500 mt-4">PIN hanya ditampilkan sekali. Simpan baik-baik.</p>
        </div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 mb-6 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-1"><?php foreach ($errors as $e) echo '<li>'.h($e).'</li>'; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 sm:p-8 space-y-5">
        <?php echo csrf_field(); ?>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap *</label>
                <input required name="nama" maxlength="120" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nomor HP / WhatsApp *</label>
                <input required name="no_hp" maxlength="20" pattern="[0-9+\-\s]{8,20}" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Alamat</label>
            <input name="alamat" maxlength="255" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kategori *</label>
                <select required name="kategori" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white">
                    <?php foreach (['Infrastruktur','Kebersihan','Keamanan','Pelayanan','Sosial','Lainnya'] as $k): ?>
                        <option value="<?php echo $k; ?>"><?php echo $k; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Kejadian</label>
                <input name="lokasi" maxlength="255" placeholder="Contoh: RT 03 / RW 01, dekat balai" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Pengaduan *</label>
            <input required name="judul" maxlength="200" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Isi Pengaduan *</label>
            <textarea required name="isi" rows="5" maxlength="5000" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Foto Pendukung (opsional, maks 10 MB)</label>
                <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-blue file:text-white hover:file:bg-brand-medium">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Koordinat (opsional)</label>
                <div class="flex gap-2">
                    <input name="latitude"  step="any" type="number" placeholder="Latitude"  class="w-1/2 rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    <input name="longitude" step="any" type="number" placeholder="Longitude" class="w-1/2 rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <button type="button" onclick="navigator.geolocation.getCurrentPosition(p=>{document.querySelector('[name=latitude]').value=p.coords.latitude;document.querySelector('[name=longitude]').value=p.coords.longitude;});"
                        class="mt-2 text-[11px] font-bold text-brand-blue hover:text-brand-dark">📍 Ambil lokasi saya</button>
            </div>
        </div>
        <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100">
            <p class="text-[11px] text-slate-500">Data Anda akan dijaga kerahasiaannya sesuai UU Perlindungan Data Pribadi.</p>
            <button type="submit" class="bg-brand-dark hover:bg-brand-medium text-white font-bold text-sm px-6 py-3 rounded-xl inline-flex items-center gap-2">
                <i data-lucide="send" class="w-4 h-4"></i> Kirim Pengaduan
            </button>
        </div>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
