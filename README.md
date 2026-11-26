# LaporKampus

**Sistem Informasi Pelaporan Kerusakan Fasilitas Kampus Berbasis Web** (Laravel + MySQL).

Pelapor (mahasiswa) mengirim laporan kerusakan fasilitas beserta foto. Admin (verifikator) memeriksa laporan dan menugaskan teknisi. Teknisi memperbaiki lalu mengisi hasilnya. Setiap perubahan status tercatat di riwayat status.

## Teknologi

- PHP 8.3, Laravel 12 (Composer)
- MySQL (Laragon)
- Blade Template, Bootstrap 5 dan Bootstrap Icons (sudah disertakan di `public/vendor`, tidak perlu internet)
- Visual Studio Code

## Persyaratan

- Laragon (PHP 8.3 dan MySQL aktif) atau PHP 8.3 + MySQL terpisah
- Composer
- Ekstensi PHP yang aktif di Laragon secara bawaan: `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `ctype`, `tokenizer`, `xml`

## Cara menjalankan (sekali di awal)

1. Buka folder `laporkampus` di VS Code, lalu buka terminal (Ctrl + `).
2. Pasang library:
   ```bash
   composer install
   ```
3. File `.env` sudah disertakan. Jika belum ada, salin dari `.env.example`. Pastikan pengaturan database sesuai MySQL Laragon (isi `DB_PASSWORD` jika MySQL Anda memakai password):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laporkampus
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat kunci aplikasi:
   ```bash
   php artisan key:generate
   ```
5. Nyalakan MySQL di Laragon, lalu buat database kosong bernama `laporkampus` lewat phpMyAdmin atau Database Manager Laragon.
6. Buat tabel dan isi data awal:
   ```bash
   php artisan migrate --seed
   ```
7. Aktifkan akses foto yang diunggah:
   ```bash
   php artisan storage:link
   ```
8. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000` di browser.

Setelah langkah 1 sampai 7 selesai, untuk membuka aplikasi berikutnya cukup jalankan `php artisan serve` (pastikan MySQL Laragon aktif).

## Akun login demo

Password semua akun: `password123` (disimpan dalam bentuk hash).

| Peran               | Email                      |
| ------------------- | -------------------------- |
| Mahasiswa (pelapor) | mahasiswa@laporkampus.test |
| Admin (verifikator) | admin@laporkampus.test     |
| Teknisi             | teknisi@laporkampus.test   |

## Daftar fitur

**Mahasiswa (pelapor)**

- Login dan logout, dashboard ringkasan laporan
- Membuat laporan kerusakan dan mengunggah foto (opsional, JPG/PNG maksimal 2 MB)
- Melihat daftar dan detail laporan milik sendiri, termasuk riwayat status
- Mengedit dan menghapus laporan selama status masih **Menunggu**

**Admin (verifikator)**

- Dashboard admin, melihat semua laporan dan detailnya
- Mengubah status laporan (Menunggu, Diverifikasi, Diproses, Selesai, Ditolak) dan menambahkan catatan petugas
- Menugaskan teknisi untuk laporan yang sudah diverifikasi
- Mencari laporan (kode `LP-0001`, deskripsi, atau nama fasilitas) dan memfilter berdasarkan kategori dan status
- Mengelola kategori, lokasi, dan fasilitas (tambah, edit, hapus)

**Teknisi**

- Melihat tugas miliknya, mengubah status tugas (Dikerjakan atau Selesai), mengisi catatan perbaikan
- Saat tugas Selesai, status laporan otomatis menjadi Selesai

**Sistem**

- Validasi input dengan pesan Bahasa Indonesia, password di-hash, proteksi halaman berdasarkan peran
- Notifikasi berhasil atau gagal, upload foto dengan nama file acak, tampilan responsif

## Alur status laporan

`Menunggu` -> `Diverifikasi` (atau `Ditolak`) -> `Diproses` (saat teknisi ditugaskan) -> `Selesai` (saat teknisi menyelesaikan).

## Kesesuaian dengan ERD (8 tabel)

| Tabel ERD      | Model           | Keterangan                                                             |
| -------------- | --------------- | ---------------------------------------------------------------------- |
| pengguna       | `Pengguna`      | Pelapor, admin (verifikator), dan teknisi dibedakan oleh kolom `peran` |
| kategori       | `Kategori`      | Satu kategori punya banyak fasilitas                                   |
| lokasi         | `Lokasi`        | Satu lokasi punya banyak fasilitas                                     |
| fasilitas      | `Fasilitas`     | Milik satu kategori dan satu lokasi                                    |
| laporan        | `Laporan`       | Diajukan satu pelapor, untuk satu fasilitas, diverifikasi satu admin   |
| lampiran       | `Lampiran`      | Foto bukti, satu laporan bisa punya banyak lampiran                    |
| penugasan      | `Penugasan`     | Admin memberi tugas, teknisi menerima tugas                            |
| riwayat_status | `RiwayatStatus` | Mencatat setiap perubahan status laporan                               |

Catatan penyesuaian (agar bisa dijelaskan saat presentasi):

- Primary key memakai nama sesuai ERD (`id_pengguna`, `id_laporan`, dan seterusnya), sehingga setiap model menulis `$primaryKey`.
- Tabel tidak memakai kolom `created_at` dan `updated_at` karena tidak ada di ERD (`$timestamps = false`).
- ERD tidak punya kolom judul dan kode laporan. Kode laporan dibuat otomatis dari id (`LP-0001`), dan pencarian memakai deskripsi kerusakan atau nama fasilitas.
- Kolom password pada ERD bernama `password_hash`, sehingga model `Pengguna` memberi tahu Laravel lewat `getAuthPassword()`.
- Nilai status adalah teks biasa (bukan tabel terpisah) karena ERD tidak memiliki tabel status.

## Struktur folder penting

```
app/
  Http/Controllers/        AuthController, DashboardController, LaporanController (pelapor)
  Http/Controllers/Admin/  LaporanController, KategoriController, LokasiController, FasilitasController
  Http/Controllers/Teknisi/TugasController
  Http/Middleware/CekPeran.php   pembatas halaman berdasarkan peran
  Models/                  Pengguna, Kategori, Lokasi, Fasilitas, Laporan, Lampiran, Penugasan, RiwayatStatus
database/migrations/       8 file pembuat tabel (sesuai ERD)
database/seeders/          DatabaseSeeder (akun demo, kategori, lokasi, fasilitas, contoh laporan)
resources/views/           tampilan Blade (layouts, partials, auth, dashboard, laporan, admin, teknisi)
routes/web.php             daftar alamat halaman
public/css/app.css         gaya tambahan (tema biru, putih, abu-abu)
lang/id/                   pesan validasi Bahasa Indonesia
```

## Panduan presentasi (bahasa sederhana)

**Apa fungsi Laravel?** Laravel adalah framework PHP: kumpulan aturan dan alat siap pakai (login, database, validasi, routing) supaya membuat website lebih cepat, rapi, dan aman.

**Apa itu MVC?** Cara membagi kode menjadi tiga bagian: Model (data), View (tampilan), Controller (pengatur alur). Contoh: saat pelapor membuka daftar laporan, Controller meminta data ke Model, lalu menampilkannya lewat View.

**Apa fungsi Model?** Mewakili satu tabel database dan relasinya. Contoh: `Laporan` mewakili tabel `laporan`, dan `Laporan::create(...)` menyimpan data ke tabel itu.

**Apa fungsi View?** File tampilan (HTML + Blade) di `resources/views`. View hanya menampilkan data, tidak mengatur logika utama.

**Apa fungsi Controller?** Menerima permintaan dari browser, memeriksa input, memakai Model, lalu mengirim hasilnya ke View. Contoh: `LaporanController@store` menyimpan laporan baru.

**Apa itu Migration?** File yang berisi rancangan tabel database (kolom dan relasi). Perintah `php artisan migrate` membuat semua tabel sesuai file-file tersebut, jadi struktur database bisa dibuat ulang kapan saja.

**Apa itu CRUD?** Create (tambah), Read (lihat), Update (ubah), Delete (hapus). Contoh: mahasiswa membuat, melihat, mengedit, dan menghapus laporan. Admin melakukan CRUD pada kategori, lokasi, dan fasilitas.

**Bagaimana alur mahasiswa membuat laporan?** Login -> klik Buat Laporan -> pilih fasilitas, isi deskripsi, unggah foto (opsional) -> Kirim. Sistem menyimpan laporan dengan status Menunggu dan mencatat riwayat statusnya. Selama masih Menunggu, laporan boleh diedit atau dihapus.

**Bagaimana alur admin memproses laporan?** Login -> buka Semua Laporan (bisa cari dan filter) -> Kelola -> periksa laporan lalu ubah status menjadi Diverifikasi atau Ditolak beserta catatan -> jika valid, pilih teknisi dan klik Beri Tugas (status menjadi Diproses). Setelah teknisi selesai, status menjadi Selesai.

**Bagaimana hubungan aplikasi dengan database?** Aplikasi membaca pengaturan MySQL di file `.env`. Controller memakai Model (Eloquent), dan Eloquent menjalankan perintah SQL ke database `laporkampus`. Data yang ditampilkan di layar berasal dari tabel-tabel tersebut.

## Daftar pemeriksaan setelah instalasi

Centang saat mencoba di komputer Anda:

- [ ] `php artisan migrate --seed` berjalan tanpa error
- [ ] Login mahasiswa, admin, dan teknisi berhasil
- [ ] Mahasiswa dapat membuat laporan (dengan dan tanpa foto)
- [ ] Mahasiswa dapat mengedit dan menghapus laporan berstatus Menunggu, dan ditolak jika status sudah lain
- [ ] Admin dapat mengubah status, menambah catatan, dan menugaskan teknisi
- [ ] Teknisi dapat menyelesaikan tugas dan status laporan menjadi Selesai
- [ ] Admin dapat menambah, mengubah, dan menghapus kategori, lokasi, dan fasilitas
- [ ] Pencarian dan filter laporan berfungsi
- [ ] Foto yang diunggah tampil di detail laporan (perlu `php artisan storage:link`)

## Pemecahan masalah singkat

- **Error koneksi database**: pastikan MySQL Laragon aktif, database `laporkampus` sudah dibuat, dan isi `.env` benar.
- **No application encryption key**: jalankan `php artisan key:generate`.
- **Foto tidak tampil**: jalankan `php artisan storage:link`.
- **Setelah mengubah `.env`**: hentikan `php artisan serve` (Ctrl + C) lalu jalankan lagi.

# Sistem-Informasi-Pelaporan-Kerusakan-Fasilitas-Kampus-
