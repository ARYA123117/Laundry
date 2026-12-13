# Perbaikan notifikasi + Midtrans Sandbox

## Langkah wajib setelah file ditimpa ke projek
1. Pastikan MySQL jalan, database `db_laundry` ada.
2. `php artisan migrate`   (membuat tabel notifikasis, pembayarans, mitra_profiles, dll yang belum ada)
3. Isi kunci Sandbox di `.env` (harus berawalan SB-Mid-server- dan SB-Mid-client-):
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
   MIDTRANS_IS_PRODUCTION=false
4. `php artisan config:clear && php artisan view:clear`
5. `php artisan midtrans:cek`   (memastikan kunci diterima Midtrans)
6. `php artisan test`
