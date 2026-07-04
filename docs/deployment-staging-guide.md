# Staging Deployment Guide

Panduan ini menyiapkan Portal Seminar & Bimbingan Farmasi Unpad untuk staging/pilot server. Dokumen ini tidak menggantikan kebijakan infrastruktur institusi; gunakan sebagai baseline teknis aplikasi.

## 1. Tujuan Staging

Staging dipakai untuk:

- Verifikasi deployment Laravel, Inertia React, Tailwind, PostgreSQL, Redis, dan queue.
- UAT role-based sebelum pilot.
- Validasi migrasi, seed dummy, laporan CSV, attendance, Zoom CSV, flyer preview, dan logbook.
- Rehearsal backup/restore sebelum data pilot penting masuk.

Staging tidak dipakai untuk:

- Data mahasiswa/dosen asli tanpa persetujuan.
- SSO, SIAT, Zoom API, Google Drive API, WhatsApp, PDF/XLSX, atau fitur di luar V1.

## 2. Server Requirements

Minimum untuk staging kecil:

- Linux server, VPS, VM, atau container host.
- PHP 8.2 atau lebih baru.
- Composer 2.
- Node.js 22 atau lebih baru dan npm.
- PostgreSQL 14 atau lebih baru.
- Redis 6 atau lebih baru.
- Web server: Nginx atau Apache.
- Process manager untuk queue worker, misalnya Supervisor atau systemd.
- HTTPS untuk staging yang bisa diakses user pilot.

PHP extension yang umum dibutuhkan:

- `bcmath`
- `ctype`
- `curl`
- `dom`
- `fileinfo`
- `filter`
- `mbstring`
- `openssl`
- `pdo`
- `pdo_pgsql`
- `pgsql`
- `tokenizer`
- `xml`
- `zip`

## 3. Environment Variables

Copy `.env.example` menjadi `.env` di server. Jangan commit `.env`.

Nilai penting staging:

```dotenv
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://staging.example.test

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=farmasi_unpad_portal_staging
DB_USERNAME=farmasi_portal_app
DB_PASSWORD=change-me-on-server

CACHE_STORE=redis
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=noreply@example.test
MAIL_FROM_NAME="${APP_NAME}"
```

Notes:

- Generate `APP_KEY` di server dengan `php artisan key:generate`.
- Gunakan password database nyata hanya di `.env` server.
- Untuk staging awal, `MAIL_MAILER=log` aman agar tidak mengirim email sungguhan.
- Bila staging memakai HTTPS, set `SESSION_SECURE_COOKIE=true`.
- Gunakan Redis untuk queue/cache agar mendekati produksi.

## 4. Database Setup

Contoh PostgreSQL:

```sql
CREATE DATABASE farmasi_unpad_portal_staging;
CREATE USER farmasi_portal_app WITH PASSWORD 'change-me-on-server';
GRANT ALL PRIVILEGES ON DATABASE farmasi_unpad_portal_staging TO farmasi_portal_app;
```

Jika PostgreSQL 15+ membatasi schema privilege, berikan privilege schema setelah konek ke database:

```sql
GRANT USAGE, CREATE ON SCHEMA public TO farmasi_portal_app;
```

## 5. Deployment Steps

Dari direktori aplikasi di server:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Untuk staging pertama yang masih memakai data dummy:

```bash
php artisan db:seed --force
```

Peringatan:

- Jangan jalankan `php artisan migrate:fresh --seed` di staging yang sudah berisi data pilot yang perlu disimpan.
- `migrate:fresh --seed` hanya aman untuk reset staging sandbox.
- Seeder saat ini berisi data dummy untuk pilot lokal/staging awal.

## 6. Web Server Notes

Document root harus menunjuk ke folder `public`.

Nginx baseline:

```nginx
server {
    listen 80;
    server_name staging.example.test;
    root /var/www/farmasi-unpad-portal/public;

    index index.php index.html;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan HTTPS melalui reverse proxy, load balancer, atau certbot sesuai kebijakan server.

## 7. Storage, Cache, Session, and Queue

Storage:

```bash
php artisan storage:link
```

Cache:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Session:

- Staging default memakai `SESSION_DRIVER=database`.
- Table `sessions` tersedia dari migrasi Laravel.
- Gunakan `SESSION_SECURE_COOKIE=true` bila memakai HTTPS.

Queue:

- Staging direkomendasikan `QUEUE_CONNECTION=redis`.
- Jalankan worker dengan Supervisor/systemd.
- Untuk smoke test tanpa worker, queue belum menjadi dependency utama workflow saat ini, tetapi tetap siapkan worker agar production parity lebih baik.

Contoh worker:

```bash
php artisan queue:work redis --sleep=3 --tries=3 --timeout=90
```

Contoh Supervisor program:

```ini
[program:farmasi-portal-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/farmasi-unpad-portal/artisan queue:work redis --sleep=3 --tries=3 --timeout=90
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/farmasi-unpad-portal/storage/logs/worker.log
stopwaitsecs=3600
```

## 8. Health Check

Laravel sudah menyediakan route `/up`.

Contoh:

```bash
curl -I https://staging.example.test/up
```

Expected:

- HTTP 200.
- Tidak membutuhkan login.
- Tidak membocorkan data aplikasi.

## 9. Post Deploy Smoke Commands

Jalankan setelah deploy:

```bash
php artisan about
php artisan route:list
php artisan migrate:status
php artisan test
npm run build
composer validate
```

Untuk staging dengan dependency production-only, bila test dependencies tidak tersedia karena `composer install --no-dev`, jalankan test di CI/build host sebelum artifact dikirim ke server.

## 10. Release and Rollback Notes

Sebelum deploy:

1. Backup database.
2. Catat commit/tag yang akan dideploy.
3. Jalankan test/build di CI atau build machine.
4. Siapkan `.env` dan credential server.

Rollback sederhana:

1. Switch symlink atau checkout ke release sebelumnya.
2. Jalankan `composer install --no-dev --prefer-dist --optimize-autoloader` bila vendor berubah.
3. Jalankan `npm run build` bila asset belum ikut artifact.
4. Jalankan `php artisan optimize:clear`.
5. Restore database hanya bila migrasi baru sudah mengubah data dan rollback kode saja tidak cukup.

## 11. Common Troubleshooting

Blank page:

- Pastikan `npm run build` sudah menghasilkan `public/build/manifest.json`.
- Jalankan `php artisan optimize:clear`.
- Cek `storage/logs/laravel.log`.

Vite manifest not found:

- Jalankan `npm ci` lalu `npm run build`.
- Pastikan `public/build` terbaca oleh web server.

500 error setelah update `.env`:

- Jalankan `php artisan config:clear` lalu `php artisan config:cache`.
- Pastikan `APP_KEY` sudah ada.

PostgreSQL connection refused:

- Cek `DB_HOST`, `DB_PORT`, firewall, service PostgreSQL, dan privilege user.

Permission denied:

- Pastikan web server user bisa menulis ke `storage` dan `bootstrap/cache`.

Session tidak bertahan:

- Cek `APP_URL`, HTTPS, `SESSION_SECURE_COOKIE`, `SESSION_DOMAIN`, dan table `sessions`.

Redis error:

- Cek `REDIS_HOST`, `REDIS_PORT`, `REDIS_PASSWORD`, dan service Redis.
- Untuk emergency staging, sementara dapat pakai `CACHE_STORE=database` dan `QUEUE_CONNECTION=database` setelah migrasi jobs tersedia.

CSV export gagal download:

- Cek permission log/storage.
- Pastikan user punya role dan department scope yang benar.

Upload Zoom CSV gagal:

- Pastikan event online/hybrid.
- Pastikan file CSV dummy valid dan di bawah batas upload.
- Cek `upload_max_filesize` dan `post_max_size` PHP bila file besar.
