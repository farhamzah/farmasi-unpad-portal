# SOP Quick Guide

Panduan singkat ini membantu tester dan operator pilot menjalankan workflow utama. Gunakan data dummy selama pilot internal.

## Prinsip Umum

- Login memakai akun dummy sesuai peran.
- Jangan memasukkan data mahasiswa, dosen, peserta Zoom, credential, atau tautan dokumen asli.
- Google Drive link hanya berupa URL. Pastikan akses dokumen diberikan manual kepada pihak yang perlu membaca.
- Zoom attendance memakai upload CSV manual, bukan Zoom API.
- Bila data tidak muncul, cek dulu peran, departemen, status workflow, dan apakah data berada di scope user yang login.

## Super Admin Fakultas

Kewenangan utama:

- Melihat dan mengelola data lintas departemen.
- Membuat flyer template.
- Generate flyer untuk event departemen mana pun.
- Membuka semua laporan dan export CSV lintas departemen.

Langkah umum:

1. Login sebagai `super.admin.fakultas@farmasi-unpad.test`.
2. Buka Dashboard untuk melihat ringkasan.
3. Buka Admin Events untuk cek event semua departemen.
4. Buka Flyer Templates untuk membuat template dummy.
5. Buka Reports untuk rekap operasional dan export CSV.

Catatan:

- Gunakan Super Admin untuk validasi lintas departemen, bukan untuk mensimulasikan batasan Admin Departemen.

## Admin Departemen

Kewenangan utama:

- Mengelola event departemen sendiri.
- Generate flyer event departemen sendiri.
- Membuat dan mengelola attendance session departemen sendiri.
- Upload Zoom CSV untuk event online/hybrid departemen sendiri.
- Melihat guidance log overview dan reports departemen sendiri.

Membuat event:

1. Login sebagai Admin Departemen.
2. Buka `/admin/events`.
3. Klik create event.
4. Isi judul, departemen, mode, lokasi/Zoom link bila sesuai, jadwal, dan status.
5. Simpan.

Generate flyer:

1. Buka `/admin/events`.
2. Pilih event departemen sendiri.
3. Buka halaman Flyer.
4. Klik Generate Flyer.
5. Pastikan preview menampilkan judul, departemen, jadwal, mode, lokasi, dan presenter bila tersedia.
6. Pastikan Zoom link tidak tampil di flyer.

Mengelola attendance:

1. Buka halaman Attendance pada event.
2. Buat session.
3. Open session saat presensi dimulai.
4. Rotate token bila perlu.
5. Bagikan attendance URL/token kepada peserta yang sudah login.
6. Review record bermasalah dan isi alasan override bila diperlukan.
7. Close session setelah selesai.

Mengelola Zoom report:

1. Buka event online/hybrid.
2. Buka Zoom Report.
3. Upload CSV dummy.
4. Review matched, unmatched, valid, dan needs_review.
5. Manual match row unmatched hanya ke user yang sesuai.
6. Ignore row dummy yang tidak relevan.

Catatan:

- Admin Departemen tidak boleh melihat atau mengubah event, attendance, flyer, Zoom report, logbook, atau export departemen lain.

## Kepala Departemen

Kewenangan utama:

- Review final registrasi departemen sendiri.
- Melihat laporan dan logbook departemen sendiri secara read-only.

Approval registrasi:

1. Login sebagai Kepala Departemen.
2. Buka `/approvals/department-head`.
3. Pilih registrasi yang menunggu final review.
4. Approve atau request revision dengan catatan.
5. Pastikan status berubah dan data tetap dalam scope departemen.

Reports:

1. Buka `/admin/reports`.
2. Review laporan event, registration, attendance, Zoom attendance, dan guidance logs.
3. Export CSV bila perlu.
4. Pastikan CSV hanya memuat departemen sendiri.

## Pembimbing

Kewenangan utama:

- Review registrasi seminar supervisee.
- Melihat dan mengomentari guidance log supervisee.
- Pembimbing primer dapat approve atau request revision sesuai policy.
- Ko-pembimbing dapat melihat dan memberi komentar bila aktif, tetapi tidak mengambil keputusan primer bila policy membatasi.

Approval registrasi:

1. Login sebagai Pembimbing.
2. Buka `/approvals/supervisor`.
3. Buka registrasi supervisee.
4. Approve atau request revision dengan catatan.

Review logbook:

1. Buka `/supervisor/guidance-logs`.
2. Buka logbook submitted.
3. Tambahkan komentar bila perlu.
4. Pembimbing primer memilih approve atau request revision.

Catatan:

- Bila logbook tidak muncul, cek apakah relasi supervisor aktif dan student berada di supervisee pembimbing tersebut.

## Mahasiswa

Kewenangan utama:

- Melihat event authenticated.
- Mendaftar seminar.
- Check-in/check-out attendance.
- Membuat, mengedit draft/revision, submit, dan melihat guidance log pribadi.

Registrasi seminar:

1. Login sebagai Mahasiswa.
2. Buka `/events`.
3. Buka event yang tersedia.
4. Klik Register.
5. Isi data presentasi dan tautan dokumen dummy.
6. Submit dan pantau status.

Attendance:

1. Buka detail event atau attendance URL dari admin.
2. Masukkan token bila diminta.
3. Check in.
4. Check out setelah acara selesai.
5. Bila lokasi diminta dan browser menolak izin, ikuti pesan validasi yang tampil.

Guidance logbook:

1. Buka `/guidance-logs`.
2. Klik create.
3. Isi meeting date, mode, topic, summary, arahan, action items, deadline, dan Drive link dummy.
4. Save draft.
5. Edit bila perlu.
6. Submit.
7. Bila supervisor meminta revisi, edit log dan submit ulang.
8. Approved log menjadi read-only.

## Sivitas Viewer

Kewenangan utama:

- Melihat event authenticated.
- Mengikuti attendance event bila session memungkinkan.
- Tidak mengakses halaman admin, laporan, approval, atau logbook privat.

Langkah umum:

1. Login sebagai Sivitas Viewer.
2. Buka `/events`.
3. Buka event published.
4. Gunakan halaman attendance bila mengikuti acara.

## Reports dan Export CSV

Area laporan:

- Events
- Registrations
- Attendance
- Zoom Attendance
- Guidance Logs

Langkah:

1. Login sebagai Super Admin, Admin Departemen, atau Kepala Departemen.
2. Buka `/admin/reports`.
3. Pilih area laporan.
4. Gunakan filter bila perlu.
5. Klik export CSV.
6. Buka CSV dan cek scope data.

Aturan scope:

- Super Admin: semua departemen.
- Admin Departemen: departemen sendiri.
- Kepala Departemen: departemen sendiri.
- Mahasiswa/Sivitas Viewer: forbidden.

## Troubleshooting Cepat

| Gejala | Cek |
|---|---|
| Halaman kosong | Pastikan Vite/dev build berjalan, refresh hard, cek browser console, dan jalankan `npm run build` |
| Route forbidden | Cek role user, relasi departemen, dan status assignment aktif |
| Data tidak muncul | Cek apakah data dummy berada di departemen user yang login |
| CSV kosong | Cek filter tanggal/status/departemen dan apakah fixture data sudah dibuat |
| Zoom CSV ditolak | Pastikan event online/hybrid dan file CSV valid |
| Check-in gagal | Cek session open, token valid, time window, lokasi/IP rule |
| Logbook tidak bisa diedit | Hanya draft atau revision_requested yang dapat diedit mahasiswa |

## Eskalasi Temuan Pilot

Saat melaporkan bug, sertakan:

- Peran dan email dummy yang dipakai.
- URL halaman.
- Langkah reproduksi.
- Data dummy yang relevan.
- Expected result dan actual result.
- Screenshot atau CSV dummy bila relevan.
- Apakah bug terkait authorization, data leakage, atau workflow blocker.
