<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id('id_penugasan');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            // Admin yang memberi tugas (relasi MEMBERI_TUGAS)
            $table->foreignId('id_pemberi')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            // Teknisi yang menerima tugas (relasi MENERIMA_TUGAS)
            $table->foreignId('id_teknisi')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->dateTime('waktu_penugasan');
            $table->string('status_tugas', 20)->default('Ditugaskan');
            $table->dateTime('waktu_selesai')->nullable();
            $table->text('catatan_perbaikan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
