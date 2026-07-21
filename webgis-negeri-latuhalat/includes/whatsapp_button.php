<?php
/**
 * Tombol WhatsApp Business (bukan live chat, memakai wa.me).
 * Nomor & greeting dibaca dari tabel `pengaturan`.
 */
$__wa_num  = get_setting($pdo ?? new PDO('sqlite::memory:'), 'whatsapp_number', '6282239716755');
$__wa_msg  = get_setting($pdo ?? new PDO('sqlite::memory:'), 'whatsapp_greeting',
    'Halo Admin Negeri Latuhalat,%0ASaya ingin menanyakan mengenai pelayanan.%0A%0ANama:%0AAlamat:%0AKeperluan:');
$__wa_href = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $__wa_num) . '?text=' . $__wa_msg;
?>
<a href="<?php echo h($__wa_href); ?>" target="_blank" rel="noopener"
   aria-label="Hubungi Admin via WhatsApp"
   class="fixed bottom-5 right-5 z-50 group flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white pl-3 pr-4 py-3 rounded-full shadow-2xl border-2 border-white/70 transition-all hover:scale-105">
    <span class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
          <path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.5 0 .18 5.32.18 11.87c0 2.09.55 4.13 1.6 5.94L0 24l6.35-1.66a11.87 11.87 0 0 0 5.7 1.45h.01c6.55 0 11.87-5.32 11.87-11.87 0-3.17-1.24-6.15-3.41-8.44ZM12.06 21.3h-.01a9.4 9.4 0 0 1-4.79-1.31l-.34-.2-3.77.99 1.01-3.67-.22-.38a9.42 9.42 0 0 1-1.44-5A9.44 9.44 0 0 1 12.06 2.4a9.4 9.4 0 0 1 6.68 2.77 9.4 9.4 0 0 1 2.77 6.68c0 5.2-4.24 9.44-9.45 9.45Zm5.19-7.06c-.28-.14-1.68-.83-1.94-.93-.26-.09-.45-.14-.63.14-.19.28-.72.93-.88 1.12-.16.19-.32.21-.6.07-.28-.14-1.19-.44-2.27-1.4-.84-.75-1.4-1.68-1.57-1.96-.16-.28-.02-.44.12-.58.13-.13.28-.32.42-.48.14-.16.19-.28.28-.46.09-.19.05-.35-.02-.49-.07-.14-.63-1.52-.87-2.09-.23-.55-.46-.48-.63-.49-.16-.01-.35-.01-.53-.01a1.03 1.03 0 0 0-.74.35c-.25.28-.97.95-.97 2.31 0 1.36.99 2.67 1.13 2.86.14.19 1.95 2.98 4.72 4.18.66.28 1.17.45 1.57.58.66.21 1.26.18 1.74.11.53-.08 1.64-.67 1.87-1.32.23-.65.23-1.2.16-1.32-.07-.11-.26-.19-.53-.33Z"/>
        </svg>
    </span>
    <span class="text-xs font-bold hidden sm:inline whitespace-nowrap">Chat Admin</span>
</a>
