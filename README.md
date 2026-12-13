# CleanCampus (Laravel 11/12)
Digitalisasi layanan laundry berbasis kawasan kampus: customer, mitra laundry, kurir, admin.

## Pasang
1. composer create-project laravel/laravel cleancampus && cd cleancampus
2. Salin semua isi folder ini ke project (timpa file yang sama).
3. Di .env: APP_TIMEZONE=Asia/Jakarta (database default sqlite sudah cukup).
4. php artisan migrate:fresh --seed
5. php artisan storage:link   (agar foto bukti pengantaran tampil)
6. php artisan serve

## Fitur utama
Katalog mitra (klik mitra untuk memesan), hitung harga dan ongkir otomatis, antar sendiri atau jemput kurir, premium, bagi hasil admin/mitra/kurir.
Komplain barang tertukar diputuskan oleh mitra (admin hanya melihat riwayat); jika disetujui, ongkos kurir ambil dan antar ulang dipotong dari pendapatan mitra. Mitra juga melihat foto bukti cucian sampai ke customer.
Notifikasi (ikon lonceng) untuk semua peran: pesanan baru, status pesanan, tugas kurir baru, komplain, dan pendaftaran yang perlu diaktifkan admin.

Pembayaran memakai **Midtrans Sandbox** (Snap): pesanan dibayar setelah cucian ditimbang, dan kurir baru bisa mengantar (atau mitra menyerahkan cucian) setelah lunas. Premium juga dibayar lewat Midtrans. Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` di `.env` (lihat `DEPLOY.md`).
Komplain yang ditolak mitra bisa dibanding sekali ke admin (keputusan admin final, ongkos tetap dari mitra). Satu komplain per pesanan. Customer bisa membatalkan pesanan sebelum kurir menjemput, dan pesanan yang menggantung 24 jam dibatalkan otomatis (`php artisan pesanan:kadaluarsa`, dijadwalkan tiap jam). Ada fitur lupa password lewat email.

Setelah menimpa file, jalankan `php artisan migrate` (menambah tabel notifikasi dan mengganti nama kolom catatan komplain).
Foto bukti dan foto toko disimpan di storage publik: pastikan `php artisan storage:link` sudah dijalankan.

## Akun demo (password: password)
admin@laundry.test | customer@laundry.test | premium@laundry.test | mitra@laundry.test (juga wangi@ dan kilat@) | kurir@laundry.test | kurir2@laundry.test
