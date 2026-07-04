# Backup and Restore Notes

Catatan ini menjelaskan backup dan restore PostgreSQL untuk staging/pilot. Sesuaikan path, nama database, dan user dengan server sebenarnya.

## 1. Prinsip Backup

- Backup database sebelum setiap deploy yang menjalankan migrasi.
- Backup sebelum UAT besar, import data dummy besar, atau reset staging.
- Simpan backup di lokasi yang tidak ikut terhapus saat deploy.
- Lindungi file backup karena dapat berisi data pilot.
- Jangan commit backup database ke git.
- Uji restore secara berkala di database terpisah.

## 2. Data yang Perlu Dicadangkan

Wajib:

- PostgreSQL database aplikasi.
- `.env` server, disimpan aman di secret manager atau backup konfigurasi internal.

Opsional:

- `storage/app` bila staging mulai menyimpan file operasional.
- `storage/logs` bila dibutuhkan untuk audit troubleshooting.

Untuk V1 saat ini, dokumen penelitian tidak disimpan di aplikasi; hanya Google Drive link yang disimpan di database.

## 3. Backup dengan pg_dump

Format custom direkomendasikan untuk restore fleksibel:

```bash
mkdir -p /var/backups/farmasi-portal
pg_dump \
  --format=custom \
  --no-owner \
  --no-acl \
  --file=/var/backups/farmasi-portal/farmasi_portal_staging_$(date +%Y%m%d_%H%M%S).dump \
  farmasi_unpad_portal_staging
```

Jika perlu memakai user tertentu:

```bash
PGPASSWORD='change-me-on-server' pg_dump \
  --host=127.0.0.1 \
  --port=5432 \
  --username=farmasi_portal_app \
  --format=custom \
  --no-owner \
  --no-acl \
  --file=/var/backups/farmasi-portal/farmasi_portal_staging_$(date +%Y%m%d_%H%M%S).dump \
  farmasi_unpad_portal_staging
```

Catatan:

- Jangan menaruh password nyata di script yang ikut git.
- Prefer `.pgpass`, environment secret, atau secret manager server.

## 4. Backup Plain SQL

Plain SQL mudah dibaca, tetapi kurang fleksibel untuk database besar:

```bash
pg_dump \
  --no-owner \
  --no-acl \
  --file=/var/backups/farmasi-portal/farmasi_portal_staging_$(date +%Y%m%d_%H%M%S).sql \
  farmasi_unpad_portal_staging
```

## 5. Verify Backup File

Untuk format custom:

```bash
pg_restore --list /var/backups/farmasi-portal/farmasi_portal_staging_YYYYMMDD_HHMMSS.dump > /tmp/farmasi_restore_list.txt
```

Pastikan command berhasil dan daftar object tidak kosong.

Untuk plain SQL:

```bash
head -n 20 /var/backups/farmasi-portal/farmasi_portal_staging_YYYYMMDD_HHMMSS.sql
```

## 6. Restore ke Database Baru

Restore ke database baru lebih aman untuk verifikasi:

```sql
CREATE DATABASE farmasi_unpad_portal_restore_test;
GRANT ALL PRIVILEGES ON DATABASE farmasi_unpad_portal_restore_test TO farmasi_portal_app;
```

Restore custom dump:

```bash
pg_restore \
  --dbname=farmasi_unpad_portal_restore_test \
  --clean \
  --if-exists \
  --no-owner \
  --no-acl \
  /var/backups/farmasi-portal/farmasi_portal_staging_YYYYMMDD_HHMMSS.dump
```

Restore plain SQL:

```bash
psql \
  --dbname=farmasi_unpad_portal_restore_test \
  --file=/var/backups/farmasi-portal/farmasi_portal_staging_YYYYMMDD_HHMMSS.sql
```

Setelah restore test:

```bash
php artisan migrate:status
php artisan tinker
```

Di tinker, cek jumlah user/event/log secara ringkas tanpa mencetak data sensitif.

## 7. Restore Mengganti Database Staging

Gunakan hanya bila sudah disetujui. Ini dapat menimpa data staging terbaru.

Langkah aman:

1. Aktifkan maintenance mode:

   ```bash
   php artisan down
   ```

2. Backup database saat ini.

3. Putuskan koneksi aktif bila diperlukan.

4. Restore dump ke database staging.

5. Jalankan migrasi bila kode release membutuhkan:

   ```bash
   php artisan migrate --force
   ```

6. Clear dan rebuild cache:

   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. Matikan maintenance mode:

   ```bash
   php artisan up
   ```

8. Jalankan checklist post-deployment.

## 8. Reset Staging Sandbox

Untuk staging yang memang sandbox dan semua pihak setuju data boleh dihapus:

```bash
php artisan migrate:fresh --seed
```

Peringatan:

- Command ini menghapus semua tabel dan data.
- Jangan jalankan di staging yang menyimpan hasil UAT/pilot yang perlu dipertahankan.
- Jangan jalankan di production.

## 9. Suggested Backup Retention

Baseline staging:

- Simpan backup harian 7 hari terakhir.
- Simpan backup sebelum deploy minimal 14 hari.
- Simpan backup sebelum UAT besar sampai UAT selesai dan diterima.

Sesuaikan dengan kapasitas storage dan kebijakan institusi.

## 10. Restore Drill

Minimal sebelum pilot:

1. Buat backup database staging.
2. Restore ke database test terpisah.
3. Arahkan `.env` lokal atau staging sementara ke database restore test.
4. Jalankan `php artisan migrate:status`.
5. Login dengan akun dummy bila data dummy tersedia.
6. Buka dashboard, event, reports, dan guidance log.
7. Catat waktu backup dan restore.

## 11. Incident Notes

Saat restore karena insiden, catat:

- Waktu insiden diketahui.
- Backup file yang dipilih.
- Alasan memilih backup tersebut.
- Commit/release aplikasi yang digunakan.
- Siapa yang menjalankan restore.
- Verifikasi setelah restore.
- Data yang mungkin hilang sejak backup dibuat.
