<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id('id_fasilitas');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->restrictOnDelete();
            $table->foreignId('id_lokasi')->constrained('lokasi', 'id_lokasi')->restrictOnDelete();
            $table->string('kode_fasilitas', 50)->unique();
            $table->string('nama_fasilitas', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
