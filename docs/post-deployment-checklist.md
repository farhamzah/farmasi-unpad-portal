# Post-Deployment Checklist

Gunakan checklist ini setelah deploy ke staging atau setelah update release staging. Status dapat diisi `Pass`, `Fail`, atau `N/A`.

## 1. Build and Runtime

| Check | Status | Catatan |
|---|---|---|
| `composer install` selesai tanpa error |  |  |
| `npm ci` atau proses build dependency selesai |  |  |
| `npm run build` menghasilkan `public/build/manifest.json` |  |  |
| `php artisan key:generate` sudah dijalankan saat setup awal |  |  |
| `php artisan config:cache` berhasil |  |  |
| `php artisan route:cache` berhasil |  |  |
| `php artisan view:cache` berhasil |  |  |
| Web server document root menunjuk ke `public` |  |  |
| `storage` dan `bootstrap/cache` writable oleh web server user |  |  |

## 2. Environment Safety

| Check | Status | Catatan |
|---|---|---|
| `.env` tidak masuk git |  |  |
| `APP_ENV=staging` |  |  |
| `APP_DEBUG=false` |  |  |
| `APP_URL` sesuai URL staging HTTPS |  |  |
| `SESSION_SECURE_COOKIE=true` bila staging memakai HTTPS |  |  |
| `MAIL_MAILER=log` atau mailer staging yang aman |  |  |
| Tidak ada credential nyata di `.env.example`, docs, seeders, atau samples |  |  |

## 3. Database and Migrations

| Check | Status | Catatan |
|---|---|---|
| PostgreSQL service aktif |  |  |
| Database staging tersedia |  |  |
| User database punya privilege schema/table yang cukup |  |  |
| `php artisan migrate --force` berhasil |  |  |
| `php artisan migrate:status` menunjukkan semua migrasi ran |  |  |
| Seeder dummy hanya dijalankan bila staging memang sandbox/dummy |  |  |
| Backup database dibuat sebelum deploy |  |  |

## 4. Redis, Cache, Session, Queue

| Check | Status | Catatan |
|---|---|---|
| Redis service aktif bila `CACHE_STORE=redis` atau `QUEUE_CONNECTION=redis` |  |  |
| `php artisan cache:clear` berhasil |  |  |
| Login session bertahan setelah refresh browser |  |  |
| Queue worker aktif bila staging memakai Redis queue |  |  |
| Worker log tidak berisi error berulang |  |  |

## 5. HTTP Smoke Test

| URL | Expected | Status | Catatan |
|---|---|---|---|
| `/up` | 200 OK |  |  |
| `/` | Landing page tampil |  |  |
| `/login` | Login page tampil |  |  |
| `/forgot-password` | Forgot password page tampil |  |  |
| `/dashboard` tanpa login | Redirect login |  |  |
| `/events` tanpa login | Redirect login |  |  |
| `/admin/events` tanpa login | Redirect login |  |  |

## 6. Role Smoke Test

Gunakan akun dummy hanya bila staging memang di-seed dengan data dummy.

| Role | Check | Status | Catatan |
|---|---|---|---|
| Super Admin | Login dan buka `/admin/reports` |  |  |
| Admin Departemen | Login dan buka `/admin/events` |  |  |
| Kepala Departemen | Login dan buka `/approvals/department-head` |  |  |
| Pembimbing | Login dan buka `/approvals/supervisor` |  |  |
| Mahasiswa | Login dan buka `/guidance-logs` |  |  |
| Sivitas Viewer | Login dan buka `/events` |  |  |
| Mahasiswa | Coba `/admin/reports`, harus forbidden |  |  |
| Sivitas Viewer | Coba `/admin/events`, harus forbidden |  |  |

## 7. Workflow Smoke Test

| Workflow | Minimal Check | Status | Catatan |
|---|---|---|---|
| Event | Admin membuka daftar event |  |  |
| Registration | Mahasiswa membuka event published dan halaman register |  |  |
| Supervisor Approval | Pembimbing membuka queue approval |  |  |
| Department Head Approval | Kadep membuka queue approval |  |  |
| Flyer | Admin membuka flyer preview event sendiri |  |  |
| Attendance | Admin membuka attendance page event sendiri |  |  |
| Zoom Report | Admin membuka Zoom report untuk event online/hybrid |  |  |
| Guidance Logbook | Mahasiswa membuka logbook index |  |  |
| Reports | Admin/Kadep membuka report scoped |  |  |
| CSV Export | Export salah satu report menghasilkan CSV download |  |  |

## 8. Security and Privacy Checks

| Check | Status | Catatan |
|---|---|---|
| Guest tidak bisa membuka halaman internal |  |  |
| Admin Departemen tidak bisa membuka data departemen lain |  |  |
| Kepala Departemen tidak bisa approve data departemen lain |  |  |
| Pembimbing tidak bisa review mahasiswa yang bukan supervisee |  |  |
| Mahasiswa tidak bisa membuka logbook/attendance/registration user lain |  |  |
| Flyer preview tidak menampilkan Zoom link |  |  |
| Zoom link hanya tampil setelah login |  |  |
| CSV export Admin/Kadep tidak bocor lintas departemen |  |  |

## 9. Commands to Record

Catat output ringkas dari:

```bash
php artisan about
php artisan route:list
php artisan migrate:status
composer validate
npm run build
php artisan test
```

Jika test suite tidak tersedia di server karena production dependencies tidak menyertakan dev packages, lampirkan hasil test dari CI atau build machine yang memakai commit sama.

## 10. Go/No-Go

Go staging bila:

- Build assets tersedia.
- Migrasi berhasil.
- Login dan route utama berjalan.
- Role scoping dasar lulus.
- Tidak ada error 500 di log selama smoke test.
- Backup awal tersedia.

No-go bila:

- `.env` salah environment atau debug aktif untuk staging publik.
- Migrasi gagal.
- Login gagal untuk semua role.
- Route admin bisa dibuka guest atau role tidak berwenang.
- CSV export bocor lintas departemen.
- Error 500 muncul pada workflow utama.
