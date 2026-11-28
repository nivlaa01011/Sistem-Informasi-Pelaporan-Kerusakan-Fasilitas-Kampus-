<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\Pengguna;
use App\Models\Penugasan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun demo (password semua akun: password123, disimpan dalam bentuk hash)
        $admin = Pengguna::create([
            'nama' => 'Admin LaporKampus',
            'email' => 'admin@laporkampus.test',
            'password_hash' => Hash::make('password123'),
            'peran' => 'admin',
        ]);

        $teknisi = Pengguna::create([
            'nama' => 'Alvin Teknisi',
            'email' => 'teknisi@laporkampus.test',
            'password_hash' => Hash::make('password123'),
            'peran' => 'teknisi',
        ]);

        $mahasiswa = Pengguna::create([
            'nama' => 'Arya Mahasiswa',
            'email' => 'mahasiswa@laporkampus.test',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pelapor',
            'jenis_pelapor' => 'Mahasiswa',
        ]);

        // 2. Kategori
        $elektronik = Kategori::create(['nama_kategori' => 'Elektronik', 'deskripsi' => 'AC, lampu, proyektor, dan perangkat listrik lain']);
        $furnitur = Kategori::create(['nama_kategori' => 'Furnitur', 'deskripsi' => 'Meja, kursi, dan lemari']);
        $sanitasi = Kategori::create(['nama_kategori' => 'Sanitasi', 'deskripsi' => 'Keran, toilet, dan saluran air']);
        Kategori::create(['nama_kategori' => 'Jaringan', 'deskripsi' => 'WiFi, router, dan kabel jaringan']);

        // 3. Lokasi
        $ruang301 = Lokasi::create(['nama_gedung' => 'Gedung Margonda', 'lantai' => '3', 'nama_ruangan' => 'Ruang 301']);
        $ruang102 = Lokasi::create(['nama_gedung' => 'Gedung Jatiwaringin', 'lantai' => '8', 'nama_ruangan' => 'Ruang 802']);
        $toilet = Lokasi::create(['nama_gedung' => 'Gedung Rawamangun', 'lantai' => '5', 'nama_ruangan' => 'Toilet Lantai 5']);

        // 4. Fasilitas
        $ac = Fasilitas::create(['id_kategori' => $elektronik->id_kategori, 'id_lokasi' => $ruang301->id_lokasi, 'kode_fasilitas' => 'AC-302-J1', 'nama_fasilitas' => 'AC Split 1 PK']);
        $proyektor = Fasilitas::create(['id_kategori' => $elektronik->id_kategori, 'id_lokasi' => $ruang102->id_lokasi, 'kode_fasilitas' => 'PRJ-802-J1', 'nama_fasilitas' => 'Proyektor']);
        Fasilitas::create(['id_kategori' => $furnitur->id_kategori, 'id_lokasi' => $ruang102->id_lokasi, 'kode_fasilitas' => 'KRS-802-J1', 'nama_fasilitas' => 'Kursi Kuliah']);
        $keran = Fasilitas::create(['id_kategori' => $sanitasi->id_kategori, 'id_lokasi' => $toilet->id_lokasi, 'kode_fasilitas' => 'KRN-502-J1', 'nama_fasilitas' => 'Keran Wastafel']);

        // 5. Contoh laporan agar dashboard langsung terisi
        // Laporan 1: masih Menunggu
        $l1 = Laporan::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_fasilitas' => $ac->id_fasilitas,
            'deskripsi_kerusakan' => 'AC tidak dingin dan meneteskan air ke lantai.',
            'detail_lokasi' => 'Pojok kiri belakang ruangan',
            'tanggal_lapor' => now()->subDays(3),
            'status_laporan' => 'Menunggu',
        ]);
        $l1->catatRiwayat(null, 'Menunggu', $mahasiswa->id_pengguna, 'Laporan diajukan');

        // Laporan 2: sedang Diproses oleh teknisi
        $l2 = Laporan::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_fasilitas' => $proyektor->id_fasilitas,
            'id_verifikator' => $admin->id_pengguna,
            'deskripsi_kerusakan' => 'Proyektor tidak menampilkan gambar.',
            'detail_lokasi' => 'Bagian depan kelas',
            'tanggal_lapor' => now()->subDays(2),
            'status_laporan' => 'Diproses',
            'catatan_verifikasi' => 'Laporan valid, diteruskan ke teknisi.',
        ]);
        $l2->catatRiwayat(null, 'Menunggu', $mahasiswa->id_pengguna, 'Laporan diajukan');
        $l2->catatRiwayat('Menunggu', 'Diverifikasi', $admin->id_pengguna, 'Laporan valid, diteruskan ke teknisi.');
        $l2->catatRiwayat('Diverifikasi', 'Diproses', $admin->id_pengguna, 'Tugas diberikan kepada ' . $teknisi->nama);
        Penugasan::create([
            'id_laporan' => $l2->id_laporan,
            'id_pemberi' => $admin->id_pengguna,
            'id_teknisi' => $teknisi->id_pengguna,
            'waktu_penugasan' => now()->subDays(2),
            'status_tugas' => 'Dikerjakan',
        ]);

        // Laporan 3: sudah Selesai
        $l3 = Laporan::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_fasilitas' => $keran->id_fasilitas,
            'id_verifikator' => $admin->id_pengguna,
            'deskripsi_kerusakan' => 'Keran wastafel bocor terus menerus.',
            'detail_lokasi' => 'Wastafel paling kanan',
            'tanggal_lapor' => now()->subDays(6),
            'status_laporan' => 'Selesai',
            'catatan_verifikasi' => 'Laporan valid.',
        ]);
        $l3->catatRiwayat(null, 'Menunggu', $mahasiswa->id_pengguna, 'Laporan diajukan');
        $l3->catatRiwayat('Menunggu', 'Diverifikasi', $admin->id_pengguna, 'Laporan valid.');
        $l3->catatRiwayat('Diverifikasi', 'Diproses', $admin->id_pengguna, 'Tugas diberikan kepada ' . $teknisi->nama);
        $l3->catatRiwayat('Diproses', 'Selesai', $teknisi->id_pengguna, 'Perbaikan selesai: Keran diganti baru.');
        Penugasan::create([
            'id_laporan' => $l3->id_laporan,
            'id_pemberi' => $admin->id_pengguna,
            'id_teknisi' => $teknisi->id_pengguna,
            'waktu_penugasan' => now()->subDays(5),
            'status_tugas' => 'Selesai',
            'waktu_selesai' => now()->subDays(4),
            'catatan_perbaikan' => 'Keran diganti baru.',
        ]);
    }
}
