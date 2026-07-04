# UAT Scenarios

Dokumen ini dipakai untuk uji penerimaan pilot Portal Seminar & Bimbingan Farmasi Unpad. Semua data uji harus dummy. Jangan gunakan NPM, NIDN, email, nomor mahasiswa, tautan Drive, atau peserta Zoom asli.

## Akun Uji

Semua akun seeder memakai password `password`.

| Peran | Email |
|---|---|
| Super Admin Fakultas | `super.admin.fakultas@farmasi-unpad.test` |
| Admin Departemen | `admin.kimia@farmasi-unpad.test` |
| Kepala Departemen | `kepala.kimia@farmasi-unpad.test` |
| Pembimbing | `pembimbing.kimia@farmasi-unpad.test` |
| Ko-Pembimbing | `kopembimbing.bio@farmasi-unpad.test` |
| Mahasiswa | `mahasiswa.s1@farmasi-unpad.test` |
| Sivitas Viewer | `viewer.civitas@farmasi-unpad.test` |

## UAT-01 Login dan Dashboard

Tujuan: memastikan login lokal, logo, dashboard, dan menu role-aware tampil benar.

Langkah:

1. Buka `/login`.
2. Login sebagai Super Admin Fakultas.
3. Buka `/dashboard`.
4. Logout, lalu ulangi untuk Admin Departemen, Kepala Departemen, Pembimbing, Mahasiswa, dan Sivitas Viewer.

Hasil yang diharapkan:

- Login berhasil dengan akun dummy.
- Dashboard menampilkan nama pengguna dan peran.
- Menu admin hanya muncul untuk peran yang berwenang.
- Mahasiswa melihat akses event dan logbook pribadi.
- Sivitas Viewer tidak melihat menu admin, laporan, atau logbook privat.

## UAT-02 Event dan Registrasi Mahasiswa

Tujuan: memastikan event yang dipublikasikan dapat dilihat dan mahasiswa dapat mendaftar.

Langkah:

1. Login sebagai Mahasiswa.
2. Buka `/events`.
3. Buka detail event yang published/open.
4. Klik daftar/register.
5. Isi judul, abstrak/ringkasan, pembimbing, dan tautan dokumen dummy.
6. Submit registrasi.

Hasil yang diharapkan:

- Event index dan detail terbuka untuk user authenticated.
- Zoom link hanya terlihat setelah login.
- Registrasi tersimpan dengan status awal workflow.
- Mahasiswa tidak bisa mengakses registrasi milik mahasiswa lain dengan menebak URL.

## UAT-03 Approval Pembimbing

Tujuan: memastikan pembimbing hanya memproses mahasiswa bimbingannya.

Langkah:

1. Login sebagai Pembimbing.
2. Buka `/approvals/supervisor`.
3. Buka registrasi yang menunggu review pembimbing.
4. Beri keputusan approve atau revision requested.
5. Coba akses registrasi yang bukan supervisee.

Hasil yang diharapkan:

- Queue hanya berisi registrasi supervisee.
- Keputusan tersimpan dan mengubah status.
- Aksi approval tercatat di audit log.
- Registrasi di luar supervisee ditolak server-side.

## UAT-04 Approval Kepala Departemen

Tujuan: memastikan Kepala Departemen hanya memproses data departemennya.

Langkah:

1. Login sebagai Kepala Departemen.
2. Buka `/approvals/department-head`.
3. Buka registrasi yang sudah disetujui pembimbing.
4. Approve atau request revision.
5. Coba akses data departemen lain.

Hasil yang diharapkan:

- Queue hanya berisi registrasi departemen sendiri.
- Keputusan final mengubah status sesuai workflow.
- Data departemen lain ditolak server-side.

## UAT-05 Flyer Generator

Tujuan: memastikan admin dapat membuat template dan generate flyer tanpa mengekspos Zoom link publik.

Langkah:

1. Login sebagai Super Admin Fakultas.
2. Buka `/admin/flyer-templates`.
3. Buat template dummy.
4. Login sebagai Admin Departemen.
5. Buka `/admin/events`.
6. Buka halaman flyer event departemen sendiri.
7. Generate flyer.
8. Coba generate flyer event departemen lain.

Hasil yang diharapkan:

- Super Admin dapat membuat template.
- Admin Departemen dapat generate flyer event departemen sendiri.
- Preview memuat judul, departemen, jadwal, mode, lokasi, dan presenter bila tersedia.
- Preview tidak menampilkan Zoom link.
- Event departemen lain ditolak.

## UAT-06 Attendance Onsite/Hybrid

Tujuan: memastikan sesi presensi, token, check-in/check-out, dan review admin berjalan.

Langkah:

1. Login sebagai Admin Departemen atau Super Admin.
2. Buka halaman attendance event.
3. Buat sesi attendance.
4. Open sesi dan rotate token.
5. Login sebagai Mahasiswa atau Sivitas Viewer.
6. Buka halaman attendance event.
7. Check in memakai token valid.
8. Check out.
9. Ulangi check-in untuk memastikan duplikasi aman.
10. Tutup sesi lalu coba check-in lagi.

Hasil yang diharapkan:

- Token/URL attendance terlihat untuk admin.
- Check-in valid membuat attendance record.
- Check-out mengisi waktu keluar.
- Duplikasi tidak membuat record ganda yang merusak data.
- Sesi tertutup menolak check-in.
- Record bermasalah dapat direview admin dengan alasan dan audit log.

## UAT-07 Zoom Report CSV

Tujuan: memastikan upload CSV Zoom, agregasi durasi, manual match, dan ignore berjalan.

Langkah:

1. Login sebagai Admin Departemen atau Super Admin.
2. Buka event online/hybrid.
3. Buka halaman Zoom report.
4. Upload `samples/zoom-report-sample.csv`.
5. Review matched, unmatched, valid, dan needs_review.
6. Manual match salah satu row unmatched ke user departemen event.
7. Ignore row dummy yang tidak relevan.
8. Coba upload ke event offline.

Hasil yang diharapkan:

- Upload CSV online/hybrid diproses.
- Row matched membuat atau memperbarui attendance record.
- Durasi cukup menjadi valid, durasi kurang menjadi needs_review.
- Row unmatched tetap terlihat untuk review.
- Manual match ke user departemen lain ditolak untuk Admin Departemen.
- Event offline menolak upload Zoom report.

## UAT-08 Guidance Logbook

Tujuan: memastikan mahasiswa, pembimbing, admin, dan kadep punya akses sesuai peran.

Langkah:

1. Login sebagai Mahasiswa.
2. Buka `/guidance-logs`.
3. Buat draft logbook dengan meeting date, mode, topic, summary, action items, deadline, dan tautan Google Drive dummy.
4. Save draft, edit, lalu submit.
5. Login sebagai Pembimbing.
6. Buka queue guidance log.
7. Tambah komentar dan request revision.
8. Login kembali sebagai Mahasiswa, edit log revision_requested, lalu resubmit.
9. Login sebagai Pembimbing, approve log.
10. Login sebagai Admin Departemen dan Kepala Departemen untuk melihat read-only overview.
11. Login sebagai Sivitas Viewer dan coba akses log privat.

Hasil yang diharapkan:

- Draft dapat diedit mahasiswa.
- Submitted tidak bisa diedit sampai revision requested.
- Revision requested dapat diedit dan dikirim ulang.
- Approved read-only untuk mahasiswa.
- Pembimbing primer dapat review; ko-pembimbing dapat komentar sesuai policy.
- Admin/Kadep hanya melihat departemen sendiri.
- Sivitas Viewer ditolak.

## UAT-09 Reports dan CSV Export

Tujuan: memastikan laporan operasional dan export CSV sesuai scope departemen.

Langkah:

1. Login sebagai Super Admin.
2. Buka `/admin/reports`.
3. Buka laporan events, registrations, attendance, zoom-attendance, dan guidance-logs.
4. Klik export CSV untuk tiap laporan.
5. Login sebagai Admin Departemen.
6. Ulangi buka laporan dan export.
7. Login sebagai Kepala Departemen.
8. Ulangi buka laporan dan export.
9. Login sebagai Mahasiswa atau Sivitas Viewer dan coba akses `/admin/reports`.

Hasil yang diharapkan:

- Super Admin melihat lintas departemen.
- Admin Departemen dan Kepala Departemen hanya melihat data departemen sendiri.
- CSV tidak berisi data departemen lain.
- Mahasiswa dan Sivitas Viewer mendapat forbidden.

## UAT-10 Security Negative Cases

Tujuan: memastikan authorization berjalan server-side, bukan hanya frontend.

Langkah:

1. Saat logout, buka `/dashboard`, `/events`, dan `/admin/events`.
2. Login sebagai Mahasiswa, buka `/admin/events`, `/admin/reports`, dan `/admin/flyer-templates`.
3. Login sebagai Admin Departemen, akses event/flyer/attendance/report departemen lain.
4. Login sebagai Pembimbing, akses logbook mahasiswa bukan bimbingannya.
5. Login sebagai Kepala Departemen, akses approval/logbook/report departemen lain.

Hasil yang diharapkan:

- Guest diarahkan login atau ditolak sesuai route.
- Mahasiswa dan Sivitas Viewer tidak bisa membuka halaman admin.
- Cross-department access ditolak server-side.
- Tidak ada data privat yang bocor di HTML, Inertia props, atau CSV export.

## Catatan Bukti UAT

Untuk tiap skenario, catat:

- Tanggal dan tester.
- Akun/peran yang dipakai.
- Browser dan viewport.
- Data dummy yang dibuat.
- Hasil pass/fail.
- Screenshot bila ada temuan UI.
- Nomor issue atau catatan perbaikan bila fail.
