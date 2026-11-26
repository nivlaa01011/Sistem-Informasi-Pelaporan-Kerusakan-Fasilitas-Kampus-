<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran', function (Blueprint $table) {
            $table->id('id_lampiran');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->string('jenis_bukti', 50);
            $table->string('jenis_media', 20);
            $table->string('nama_file', 255);
            $table->string('url_file', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran');
    }
};
