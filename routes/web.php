<?php

use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Teknisi\TugasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CetakLaporanController;

// Halaman awal diarahkan ke dashboard (yang belum login otomatis ke halaman login)
Route::redirect('/', '/dashboard');

Route::get('/create-symlink', function () {
    symlink(storage_path('app/public'), public_path('storage'));
});

// Halaman untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Halaman untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pelapor (mahasiswa)
    Route::middleware('peran:pelapor')->group(function () {
        Route::resource('laporan', LaporanController::class)->parameters(['laporan' => 'laporan']);
        Route::get('laporan/{laporan}/cetak', [CetakLaporanController::class, 'detail'])->name('laporan.cetak');
    });

    // Admin (verifikator)
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        // Cetak PDF (rute 'laporan/cetak' harus di atas 'laporan/{laporan}')
        Route::get('laporan/cetak', [CetakLaporanController::class, 'rekap'])->name('laporan.cetak');
        Route::get('laporan/{laporan}/cetak', [CetakLaporanController::class, 'detail'])->name('laporan.cetak-detail');
        Route::get('laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
        Route::put('laporan/{laporan}/status', [AdminLaporanController::class, 'ubahStatus'])->name('laporan.status');
        Route::post('laporan/{laporan}/tugas', [AdminLaporanController::class, 'tugaskan'])->name('laporan.tugas');

        Route::resource('kategori', KategoriController::class)->except('show')->parameters(['kategori' => 'kategori']);
        Route::resource('lokasi', LokasiController::class)->except('show')->parameters(['lokasi' => 'lokasi']);
        Route::resource('fasilitas', FasilitasController::class)->except('show')->parameters(['fasilitas' => 'fasilitas']);
    });

    // Teknisi
    Route::middleware('peran:teknisi')->prefix('teknisi')->name('teknisi.')->group(function () {
        Route::get('tugas', [TugasController::class, 'index'])->name('tugas.index');
        Route::get('tugas/{tugas}', [TugasController::class, 'show'])->name('tugas.show');
        Route::put('tugas/{tugas}', [TugasController::class, 'update'])->name('tugas.update');
    });
});
