PERBAIKAN v2 — WebGIS Negeri Latuhalat
======================================

1) dokumen.php  (TIMPA file lama)
   - Semua tombol Unduh sekarang lewat handler ?unduh=<id> sehingga
     server bisa cek apakah file benar-benar ada.
   - Kalau file tercatat di DB tapi tidak ada di folder uploads/,
     halaman menampilkan pesan ramah, bukan 404 Apache.
   - Path yang tersimpan sebagai "uploads/xxx.pdf" atau "xxx.pdf"
     sama-sama ditangani (prefiks uploads/ dinormalisasi).
   - CATATAN: file contoh-keputusan-raja.pdf pada screenshot memang
     tidak ada di folder uploads/. Upload ulang berkasnya, atau
     hapus baris DB-nya.

2) webgis-popup-gmaps-snippet.js  (file BARU)
   - Simpan ke: assets/js/webgis-popup-gmaps-snippet.js
   - Include di webgis.php SEBELUM script pembuat marker:
       <script src="assets/js/webgis-popup-gmaps-snippet.js"></script>
   - Pada kode L.marker(...).bindPopup(...), ganti isi popup jadi:
       .bindPopup(buildPopupHTML({
           nama: item.nama, alamat: item.alamat,
           lat: item.lat, lng: item.lng
       }))
   - Popup akan menampilkan tombol "Navigasi" (buka arah Google Maps)
     dan "Google Maps" (buka lokasi di Google Maps) saat online.
     Saat offline tombol berubah jadi disabled bertuliskan "Offline".

3) footer-copyright-snippet.php
   - Tempel isinya ke bagian bawah includes/footer.php di dalam
     <footer>...</footer> Anda. Baris copyright IAKN Ambon akan
     muncul di semua halaman.
