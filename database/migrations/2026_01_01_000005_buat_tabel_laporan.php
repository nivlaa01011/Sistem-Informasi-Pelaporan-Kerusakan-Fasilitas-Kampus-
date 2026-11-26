<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            // Pelapor yang mengajukan laporan (relasi MENGAJUKAN)
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            // Fasilitas yang dilaporkan (relasi DILAPORKAN)
            $table->foreignId('id_fasilitas')->constrained('fasilitas', 'id_fasilitas')->restrictOnDelete();
            // Verifikator yang memeriksa laporan (relasi MEMVERIFIKASI)
            $table->foreignId('id_verifikator')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->text('deskripsi_kerusakan');
            $table->string('detail_lokasi', 255)->nullable();
            $table->dateTime('tanggal_lapor');
            $table->string('status_laporan', 20)->default('Menunggu');
            $table->text('catatan_verifikasi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
