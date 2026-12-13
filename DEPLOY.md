# Deploy CleanCampus ke VPS (Ubuntu 24.04)

Aplikasi ini tidak memakai queue worker atau Redis, jadi cukup Nginx + PHP 8.4 + MySQL. Satu cron dibutuhkan untuk membatalkan pesanan yang menggantung (langkah 6).
Spesifikasi awal yang cukup: 1 vCPU, 2 GB RAM, 20 GB SSD. Pilih lokasi server di Indonesia atau Singapura.

## 1. Siapkan server (sekali saja)
```bash
sudo apt update && sudo apt -y upgrade
sudo apt -y install nginx mysql-server unzip git ufw software-properties-common
sudo add-apt-repository -y ppa:ondrej/php && sudo apt update
sudo apt -y install php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-bcmath php8.4-gd php8.4-intl
curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
sudo ufw allow OpenSSH && sudo ufw allow 'Nginx Full' && sudo ufw enable
```

## 2. Database
```bash
sudo mysql
CREATE DATABASE cleancampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'cleancampus'@'localhost' IDENTIFIED BY 'PASSWORD_KUAT';
GRANT ALL ON cleancampus.* TO 'cleancampus'@'localhost'; EXIT;
```

## 3. Upload project
Unggah zip (tanpa `vendor` dan `.env`) ke `/var/www/cleancampus`, lalu:
```bash
cd /var/www/cleancampus
composer install --no-dev --optimize-autoloader
cp .env.production.example .env      # lalu edit: APP_URL, DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate --force
php artisan migrate --force --seed   # production: hanya membuat 1 admin dari .env, tanpa akun demo
php artisan storage:link
sudo chown -R www-data:www-data storage bootstrap/cache && sudo chmod -R 775 storage bootstrap/cache
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Setelah berhasil, hapus `ADMIN_PASSWORD` dari `.env` dan ganti password admin lewat aplikasi.

## 4. Nginx `/etc/nginx/sites-available/cleancampus`
```nginx
server {
    listen 80;
    server_name domainkamu.com www.domainkamu.com;
    root /var/www/cleancampus/public;
    index index.php;
    client_max_body_size 8M;          # foto bukti maks 4 MB
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.4-fpm.sock; }
    location ~ /\.(?!well-known) { deny all; }
}
```
```bash
sudo ln -s /etc/nginx/sites-available/cleancampus /etc/nginx/sites-enabled/ && sudo nginx -t && sudo systemctl reload nginx
sudo apt -y install certbot python3-certbot-nginx && sudo certbot --nginx -d domainkamu.com -d www.domainkamu.com
```

## 5. Midtrans Sandbox (pembayaran)
1. Daftar di https://dashboard.sandbox.midtrans.com, pilih environment **Sandbox**, buka **Settings > Access Keys**.
2. Isi `.env`: `MIDTRANS_SERVER_KEY=SB-Mid-server-...`, `MIDTRANS_CLIENT_KEY=SB-Mid-client-...`, `MIDTRANS_IS_PRODUCTION=false`, lalu `php artisan config:cache`.
3. Di dashboard Midtrans buka **Settings > Configuration**, isi **Payment Notification URL** dengan `https://domainkamu.com/midtrans/notifikasi` (HTTPS wajib, dan URL harus bisa diakses dari internet).
4. Coba bayar: buat pesanan, mitra terima lalu "mulai cuci", customer klik **Bayar sekarang**. Gunakan simulator Midtrans (kartu uji, QRIS, GoPay, virtual account) sesuai panduan di https://docs.midtrans.com/docs/testing-payment-on-sandbox
5. Di komputer lokal webhook tidak bisa menjangkau `127.0.0.1`. Tidak masalah: setelah popup ditutup, aplikasi menanyakan status ke Midtrans sendiri.
6. Server key itu rahasia: jangan dibagikan, jangan di-commit, jangan ditaruh di JavaScript. Hanya client key yang tampil di halaman.
Untuk uang sungguhan nanti: ganti dengan kunci Production, set `MIDTRANS_IS_PRODUCTION=true`, dan lengkapi verifikasi bisnis di Midtrans.

## 6. Cron dan email
```bash
echo '* * * * * www-data cd /var/www/cleancampus && php artisan schedule:run >> /dev/null 2>&1' | sudo tee /etc/cron.d/cleancampus-schedule
```
Cron ini menjalankan `pesanan:kadaluarsa` tiap jam (membatalkan pesanan yang tidak diproses 24 jam).
Email reset password butuh SMTP. Isi `MAIL_*` di `.env` (Gmail: aktifkan verifikasi 2 langkah lalu buat App Password), lalu `php artisan config:cache`.

## 7. Backup harian (wajib, karena ada uang dan riwayat transaksi)
```bash
sudo mkdir -p /var/backups/cleancampus
echo '0 2 * * * root mysqldump cleancampus | gzip > /var/backups/cleancampus/db-$(date +\%F).sql.gz && tar czf /var/backups/cleancampus/foto-$(date +\%F).tgz -C /var/www/cleancampus/storage/app/public . && find /var/backups/cleancampus -mtime +14 -delete' | sudo tee /etc/cron.d/cleancampus-backup
```
Salin folder backup ke luar server secara berkala (Google Drive, rclone, atau unduh manual).

## Update versi berikutnya
```bash
cd /var/www/cleancampus   # timpa file, lalu:
composer install --no-dev --optimize-autoloader && php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan view:clear
```
