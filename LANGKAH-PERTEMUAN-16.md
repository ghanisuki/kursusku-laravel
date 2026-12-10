# UAS Project Akhir 16

Tiga fitur: Audit Log Aktivitas, Upload Foto + Detail Kursus, Advanced Analytics Dashboard.
Semua halaman terhubung ke Beranda (navbar, breadcrumb, kartu course, panel staff).

## 1. Audit Log Aktivitas (`/admin/activity-logs`, khusus Admin)
- Tabel `activity_logs`: user, role, action (CREATE/UPDATE/DELETE), module, record, deskripsi, IP, waktu.
- Dicatat otomatis oleh `App\Support\ActivityLogger` dari controller Course, Participant, Enrollment, Staff, dan pendaftaran publik.
- Nama dan role disalin saat aktivitas terjadi, jadi log tetap benar walau akun dihapus.
- Filter: Action, Module, User, Tanggal.

## 2. Foto dan Detail Kursus
- Kolom baru di `courses`: `cover_path`, `icon_path`, `instructor`, `duration`, `level`, `learning_points`.
- Form Tambah/Edit Course: upload cover (maks 3 MB) dan icon (maks 1 MB), JPG/PNG/WEBP.
- Tanpa gambar: cover gradasi dan icon inisial (default).
- Beranda dan `/katalog` menampilkan kartu course dari database. Klik kartu membuka `/katalog/{id}` (publik), lalu tombol Daftar Course Ini membuka `/registrasi` dengan course sudah terpilih.
- Course draft tidak tampil di publik.

## 3. Advanced Analytics Dashboard (`/admin`, Admin dan Operator)
- KPI tambahan: Enrollment Bulan Ini, Course Paling Diminati, Rata-rata Enrollment per Course, Pemakaian Total Kuota.
- Grafik 1: Enrollment per Course (perbandingan popularitas).
- Grafik 2: Trend Enrollment 6 Bulan (perkembangan dari waktu ke waktu).
- Tabel Kapasitas Course (terdaftar, sisa, keterangan).
- Semua angka dari query database, bukan data statis.

## Pengujian sesuai tabel dosen
| Pengujian | Hasil yang diharapkan | Cara uji manual |
|---|---|---|
| Admin membuat Course | Audit CREATE tercatat | Course > Tambah Course > buka Audit Log |
| Admin mengubah Participant | Audit UPDATE tercatat | Participant > Edit > Simpan > Audit Log |
| Admin menghapus data | Audit DELETE tercatat | Hapus course/participant > Audit Log |
| Operator melakukan aktivitas | Nama Operator tercatat | Login operator, tambah course, login admin, Audit Log |
| Audit Log difilter | Data sesuai filter | Pilih Action/Module/User/Tanggal > Filter Log |
| Admin/operator edit kursus | Tampilan kursus berubah beserta detailnya | Edit course, ganti cover, icon, instruktur > lihat Detail dan Beranda |
| Dashboard dibuka | KPI berasal dari database | Menu Dashboard |
| Grafik pertama | Data sesuai database | Bandingkan dengan Laporan Enrollment |
| Grafik kedua | Data sesuai database | Bandingkan dengan tanggal enrollment |
| Data database berubah | Dashboard ikut berubah | Tambah enrollment, refresh Dashboard |

Tes otomatis: `php artisan test` (84 tes, termasuk ActivityLogTest, DashboardTest, CourseMediaTest, PagesSmokeTest).

## Catatan penggunaan AI
Dibantu Claude untuk menyusun kode audit log, upload cover/icon course, dan dashboard analitik. Kode diuji dengan `php artisan test` dan dicoba manual di browser.
