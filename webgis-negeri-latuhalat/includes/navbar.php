<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
$is_logged_in = isset($_SESSION['admin_user']);
$user_info = $is_logged_in ? ($_SESSION['admin_name'] ?? $_SESSION['admin_user']) : null;
?>
<nav class="sticky top-0 z-50 bg-brand-dark text-white border-b-4 border-brand-gold shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo Brand -->
            <a href="<?php echo BASE_URL; ?>index.php" class="flex items-center space-x-3 cursor-pointer">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center p-1 overflow-hidden">
                    <div class="w-full h-full bg-brand-dark rounded-full flex items-center justify-center text-[10px] font-bold text-white">
                        LHG
                    </div>
                </div>
                <div>
                    <span class="text-sm font-extrabold tracking-tight text-white uppercase block">
                        Negeri Latuhalat
                    </span>
                    <p class="text-[9px] font-medium text-slate-300 tracking-widest uppercase">
                        Kec. Nusaniwe • Ambon
                    </p>
                </div>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center space-x-1.5">
                <!-- Beranda -->
                <a href="<?php echo BASE_URL; ?>index.php"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 <?php echo $current_page === 'index.php' ? 'text-brand-gold bg-white/10' : 'text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50'; ?>">
                    Beranda
                </a>

                <!-- Dropdown Profil -->
                <div class="relative group">
                    <button class="flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50 transition-all duration-200">
                        <span>Profil</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-300 group-hover:text-cyan-200 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-52 rounded-xl bg-brand-dark border border-white/10 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1.5 space-y-1">
                        <a href="<?php echo BASE_URL; ?>profil.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="landmark" class="w-3.5 h-3.5 text-brand-gold"></i>
                            <span>Profil & Sejarah</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>pemerintahan.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-cyan-400"></i>
                            <span>Pemerintahan</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>raja.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="crown" class="w-3.5 h-3.5 text-brand-gold"></i>
                            <span>Raja Negeri</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>saniri.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="landmark" class="w-3.5 h-3.5 text-amber-400"></i>
                            <span>Saniri Negeri</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>aparatur.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="users" class="w-3.5 h-3.5 text-emerald-400"></i>
                            <span>Aparatur Negeri</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>dokumen.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="file-text" class="w-3.5 h-3.5 text-rose-400"></i>
                            <span>Dokumen Pemerintahan</span>
                        </a>
                    </div>
                </div>

                <!-- Keuangan Negeri -->
                <a href="<?php echo BASE_URL; ?>keuangan.php"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 <?php echo $current_page === 'keuangan.php' ? 'text-brand-gold bg-white/10' : 'text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50'; ?>">
                    Keuangan Negeri
                </a>

                <!-- Dropdown Kelembagaan -->
                <div class="relative group">

                    <button class="flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50 transition-all duration-200">
                        <span>Kelembagaan</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-300 group-hover:text-cyan-200 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-56 rounded-xl bg-brand-dark border border-white/10 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1.5 space-y-1">
                        <a href="<?php echo BASE_URL; ?>kelembagaan.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="landmark" class="w-3.5 h-3.5 text-brand-gold"></i>
                            <span>Saniri Negeri & Aset Adat</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>sarpras.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="book-open" class="w-3.5 h-3.5 text-cyan-400"></i>
                            <span>Daftar Aset & Sarpras</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Data Desa -->
                <div class="relative group">
                    <button class="flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50 transition-all duration-200">
                        <span>Data & Transparansi</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-300 group-hover:text-cyan-200 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-56 rounded-xl bg-brand-dark border border-white/10 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1.5 space-y-1">
                        <a href="<?php echo BASE_URL; ?>penduduk.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="users" class="w-3.5 h-3.5 text-indigo-400"></i>
                            <span>Statistik Kependudukan</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>inventaris.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="book-open" class="w-3.5 h-3.5 text-rose-400"></i>
                            <span>Inventaris Negeri</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>sarpras.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="map" class="w-3.5 h-3.5 text-teal-400"></i>
                            <span>Sarana & Prasarana</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>bansos.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-brand-gold"></i>
                            <span>Bantuan Sosial (Bansos)</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Potensi & Wisata -->
                <div class="relative group">
                    <button class="flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50 transition-all duration-200">
                        <span>Potensi & Wisata</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-300 group-hover:text-cyan-200 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-52 rounded-xl bg-brand-dark border border-white/10 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1.5 space-y-1">
                        <a href="<?php echo BASE_URL; ?>potensi.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="compass" class="w-3.5 h-3.5 text-blue-400"></i>
                            <span>Potensi Unggulan</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>pariwisata.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="map" class="w-3.5 h-3.5 text-cyan-400"></i>
                            <span>Destinasi Wisata</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>budaya.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-orange-400"></i>
                            <span>Budaya Maluku & Sasi</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>umkm.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="users" class="w-3.5 h-3.5 text-teal-400"></i>
                            <span>UMKM Latuhalat</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Publikasi -->
                <div class="relative group">
                    <button class="flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50 transition-all duration-200">
                        <span>Publikasi</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-300 group-hover:text-cyan-200 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute right-0 mt-2 w-52 rounded-xl bg-brand-dark border border-white/10 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1.5 space-y-1">
                        <a href="<?php echo BASE_URL; ?>berita.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="book-open" class="w-3.5 h-3.5 text-blue-400"></i>
                            <span>Kabar Berita</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>agenda.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="landmark" class="w-3.5 h-3.5 text-amber-400"></i>
                            <span>Agenda Kegiatan</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>pengumuman.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-red-400"></i>
                            <span>Pengumuman</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>galeri.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="compass" class="w-3.5 h-3.5 text-emerald-400"></i>
                            <span>Galeri Foto</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>video.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="compass" class="w-3.5 h-3.5 text-purple-400"></i>
                            <span>Galeri Video</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>faq.php" class="w-full text-left px-3 py-2 rounded-lg text-[11px] font-bold text-slate-100 hover:bg-brand-medium hover:text-brand-gold flex items-center space-x-2">
                            <i data-lucide="book-open" class="w-3.5 h-3.5 text-teal-400"></i>
                            <span>Tanya Jawab (FAQ)</span>
                        </a>
                    </div>
                </div>

                <!-- WebGIS Button -->
                <a href="<?php echo BASE_URL; ?>webgis.php"
                   class="flex items-center space-x-1.5 px-4 py-1.5 rounded-lg text-xs font-bold shadow-md transition-all duration-200 border <?php echo $current_page === 'webgis.php' ? 'bg-brand-gold text-brand-dark border-brand-gold' : 'bg-white/10 hover:bg-white/20 text-white border-white/20'; ?>">
                    <i data-lucide="map" class="w-3.5 h-3.5"></i>
                    <span>Eksplorasi WebGIS</span>
                </a>

                <!-- Pengaduan -->
                <a href="<?php echo BASE_URL; ?>pengaduan.php"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 <?php echo $current_page === 'pengaduan.php' ? 'text-brand-gold bg-white/10' : 'text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50'; ?>">
                    Pengaduan
                </a>

                <?php include __DIR__ . '/global_search.php'; ?>

                <!-- Kontak -->
                <a href="<?php echo BASE_URL; ?>kontak.php"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 <?php echo $current_page === 'kontak.php' ? 'text-brand-gold bg-white/10' : 'text-slate-200 hover:text-cyan-200 hover:bg-brand-medium/50'; ?>">
                    Kontak
                </a>

                <?php if ($is_logged_in): ?>
                    <div class="ml-2 flex items-center gap-1">
                        <a href="<?php echo BASE_URL; ?>admin/index.php" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-gold hover:bg-brand-gold/90 text-brand-dark shadow-md" title="Buka Panel Admin">
                            <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 inline"></i>
                            <span class="hidden xl:inline"><?php echo h($user_info); ?></span>
                            <span class="xl:hidden">Panel</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>admin/logout.php" onclick="return confirm('Yakin keluar?');" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-500/90 hover:bg-rose-500 text-white shadow-md">
                            <i data-lucide="log-out" class="w-3.5 h-3.5 inline"></i>
                            <span class="hidden xl:inline">Logout</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="lg:hidden flex items-center space-x-2">
                <a href="<?php echo BASE_URL; ?>webgis.php" class="p-2 rounded-lg bg-white/10 text-brand-gold border border-white/20 flex items-center">
                    <i data-lucide="map" class="w-5 h-5"></i>
                </a>
                <button id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none">
                    <i id="mobile-menu-icon" data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu (Hidden by Default) -->
    <div id="mobile-menu" class="hidden lg:hidden bg-brand-dark border-b border-white/10 px-4 pt-2 pb-6 space-y-2 shadow-inner text-white max-h-[80vh] overflow-y-auto">
        <a href="<?php echo BASE_URL; ?>index.php" class="block w-full text-left px-3 py-2 rounded-lg text-sm font-bold text-slate-200 hover:bg-brand-medium hover:text-brand-gold">
            Beranda
        </a>
        
        <div class="border-t border-white/10 my-1"></div>
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Profil Desa</p>
        <a href="<?php echo BASE_URL; ?>profil.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Sejarah & Profil</a>
        <a href="<?php echo BASE_URL; ?>pemerintahan.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Pemerintahan</a>
        <a href="<?php echo BASE_URL; ?>aparatur.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Aparatur Negeri</a>

        <div class="border-t border-white/10 my-1"></div>
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelembagaan & Keuangan</p>
        <a href="<?php echo BASE_URL; ?>keuangan.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Keuangan Negeri</a>
        <a href="<?php echo BASE_URL; ?>kelembagaan.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Saniri Negeri & Aset Adat</a>

        <div class="border-t border-white/10 my-1"></div>
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Data & Transparansi</p>
        <a href="<?php echo BASE_URL; ?>penduduk.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Statistik Penduduk</a>
        <a href="<?php echo BASE_URL; ?>inventaris.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Inventaris</a>
        <a href="<?php echo BASE_URL; ?>sarpras.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Sarana & Prasarana</a>
        <a href="<?php echo BASE_URL; ?>bansos.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Bantuan Sosial (Bansos)</a>

        <div class="border-t border-white/10 my-1"></div>
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Destinasi & Budaya</p>
        <a href="<?php echo BASE_URL; ?>potensi.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Potensi Desa</a>
        <a href="<?php echo BASE_URL; ?>pariwisata.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Pariwisata</a>
        <a href="<?php echo BASE_URL; ?>budaya.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Budaya & Sasi</a>
        <a href="<?php echo BASE_URL; ?>umkm.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">UMKM Latuhalat</a>

        <div class="border-t border-white/10 my-1"></div>
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kabar Publikasi</p>
        <a href="<?php echo BASE_URL; ?>berita.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Berita</a>
        <a href="<?php echo BASE_URL; ?>agenda.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Agenda</a>
        <a href="<?php echo BASE_URL; ?>pengumuman.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Pengumuman</a>
        <a href="<?php echo BASE_URL; ?>galeri.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Galeri Foto</a>
        <a href="<?php echo BASE_URL; ?>video.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Galeri Video</a>
        <a href="<?php echo BASE_URL; ?>faq.php" class="block w-full text-left px-5 py-1.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Tanya Jawab (FAQ)</a>

        <div class="border-t border-white/10 my-2"></div>
        <a href="<?php echo BASE_URL; ?>kontak.php" class="block w-full text-left px-3 py-2 rounded-lg text-sm font-bold text-slate-200 hover:bg-brand-medium hover:text-brand-gold">
            Kontak Kami</a>
        <a href="<?php echo BASE_URL; ?>pengaduan.php" class="block w-full text-left px-3 py-2 rounded-lg text-sm font-bold text-slate-200 hover:bg-brand-medium hover:text-brand-gold">Pengaduan Masyarakat
        </a>

        <?php if ($is_logged_in): ?>
        <div class="pt-2 px-3 space-y-2">
            <a href="<?php echo BASE_URL; ?>admin/index.php" class="block w-full py-2 bg-brand-gold text-brand-dark hover:bg-brand-gold/90 rounded-lg text-center text-xs font-bold shadow-md">
                Panel Admin (<?php echo h($user_info); ?>)
            </a>
            <a href="<?php echo BASE_URL; ?>admin/logout.php" onclick="return confirm('Yakin keluar?');" class="block w-full py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg text-center text-xs font-bold shadow-md">
                Logout
            </a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<script>
    // Mobile menu toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('mobile-menu-icon');
    
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const isHidden = mobileMenu.classList.contains('hidden');
            
            // Toggle icon
            if (isHidden) {
                menuIcon.setAttribute('data-lucide', 'menu');
            } else {
                menuIcon.setAttribute('data-lucide', 'x');
            }
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    }
</script>
