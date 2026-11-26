<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('password_hash');
            $table->string('peran', 20);                     // admin, pelapor, teknisi
            $table->string('jenis_pelapor', 20)->nullable(); // Mahasiswa, Dosen, Staf
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
