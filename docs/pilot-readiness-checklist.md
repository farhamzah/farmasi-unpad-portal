# Pilot Readiness Checklist

Checklist ini dipakai sebelum Portal Seminar & Bimbingan Farmasi Unpad dibuka untuk pilot internal. Tandai setiap item dengan status `Ready`, `Needs Action`, atau `N/A`.

## 1. Environment

| Item | Status | Catatan |
|---|---|---|
| PHP, Composer, Node.js, npm, PostgreSQL, dan Redis tersedia di server pilot |  |  |
| `.env` dibuat dari `.env.example` dan tidak masuk git |  |  |
| `APP_ENV`, `APP_URL`, `DB_*`, `CACHE_STORE`, dan `QUEUE_CONNECTION` sudah sesuai lingkungan pilot |  |  |
| `APP_DEBUG=false` untuk environment non-local |  |  |
| Storage dan cache Laravel writable |  |  |
| Backup database pilot disiapkan sebelum UAT |  |  |
| Mailer diset ke mode aman atau log-only bila email nyata belum disetujui |  |  |

## 2. Installation Checks

Jalankan sebelum pilot:

```bash
composer install
npm install
php artisan migrate:fresh --seed
php artisan test
npm run build
composer validate
php artisan route:list
```

Kriteria lulus:

- Migrasi dan seeder selesai tanpa error.
- Test suite lulus.
- Build frontend lulus.
- Route list tidak memunculkan route admin tanpa middleware `auth` dan role/policy yang sesuai.

## 3. Data and Privacy

| Item | Status | Catatan |
|---|---|---|
| Seeder hanya berisi data dummy |  |  |
| Tidak ada email, NPM, NIDN, token, atau tautan Drive nyata di repo |  |  |
| Sample CSV Zoom memakai data dummy |  |  |
| Google Drive link hanya disimpan sebagai URL, file tidak diupload ke aplikasi |  |  |
| Tester memahami bahwa Drive permission harus diberikan manual di luar aplikasi |  |  |
| Export CSV diverifikasi tidak bocor lintas departemen untuk Admin/Kadep |  |  |

## 4. Access and Role Matrix

| Item | Status | Catatan |
|---|---|---|
| Super Admin dapat melihat lintas departemen |  |  |
| Admin Departemen hanya dapat mengelola departemen sendiri |  |  |
| Kepala Departemen hanya dapat approve/view departemen sendiri |  |  |
| Pembimbing hanya dapat melihat supervisee yang aktif |  |  |
| Mahasiswa hanya dapat melihat data registrasi, attendance, dan logbook sendiri |  |  |
| Sivitas Viewer hanya dapat melihat event authenticated yang relevan |  |  |
| Route admin ditolak untuk Mahasiswa dan Sivitas Viewer |  |  |
| Cross-department ID guessing ditolak server-side |  |  |

## 5. Core Workflow Readiness

| Workflow | Status | Catatan |
|---|---|---|
| Admin membuat event dan membuka event |  |  |
| Mahasiswa mendaftar seminar |  |  |
| Pembimbing approve atau request revision registrasi |  |  |
| Kepala Departemen approve atau request revision registrasi |  |  |
| Admin generate flyer HTML preview |  |  |
| Admin membuat sesi attendance dan rotate token |  |  |
| Participant check-in dan check-out |  |  |
| Admin review attendance record bermasalah dengan alasan |  |  |
| Admin upload Zoom CSV online/hybrid |  |  |
| Admin manual match/ignore row Zoom unmatched |  |  |
| Mahasiswa membuat, submit, revisi, dan melihat logbook approved |  |  |
| Pembimbing komentar, request revision, dan approve logbook |  |  |
| Admin/Kadep melihat logbook read-only sesuai scope |  |  |
| Laporan dan export CSV berjalan untuk lima area laporan |  |  |

## 6. Audit and Security Hygiene

| Item | Status | Catatan |
|---|---|---|
| Approval registrasi membuat audit log |  |  |
| Review/revisi logbook membuat audit log |  |  |
| Manual attendance override membuat audit log dan reason wajib |  |  |
| Zoom manual match/ignore membuat audit log |  |  |
| Zoom link tidak tampil untuk guest |  |  |
| Flyer preview tidak menampilkan Zoom link |  |  |
| Validasi Google Drive URL tersedia di form logbook/registrasi terkait |  |  |
| File `.env`, build artifact sensitif, dan token tidak masuk git |  |  |

## 7. UAT Execution

| Item | Status | Catatan |
|---|---|---|
| Tester dan jadwal UAT ditentukan |  |  |
| Akun dummy dan password dibagikan melalui kanal aman |  |  |
| Skenario `docs/uat-scenarios.md` dijalankan |  |  |
| Screenshot dan catatan bug dikumpulkan |  |  |
| Temuan kritikal selesai atau punya workaround jelas |  |  |
| Product Owner memberi keputusan go/no-go |  |  |

## 8. Pilot Go/No-Go

Go bila semua kondisi ini terpenuhi:

- `php artisan migrate:fresh --seed`, `php artisan test`, `npm run build`, `composer validate`, dan `php artisan route:list` lulus.
- Tidak ada bug authorization, cross-department leak, atau export leak yang terbuka.
- Alur event, registrasi, approval, flyer, attendance, Zoom CSV, logbook, dan reports dapat dijalankan dengan data dummy.
- Tim pilot memahami batasan V1: local login, manual Zoom CSV, Google Drive link-only, tanpa SSO, tanpa Drive API, tanpa WhatsApp, tanpa Zoom API.

No-go bila ada salah satu kondisi ini:

- Test suite gagal pada authorization atau data leakage.
- Admin Departemen atau Kepala Departemen dapat melihat data departemen lain.
- Mahasiswa atau Sivitas Viewer dapat mengakses data privat atau halaman admin.
- Export CSV bocor lintas departemen.
- Migration/seeder tidak dapat dijalankan bersih.
