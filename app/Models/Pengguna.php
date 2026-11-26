<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model untuk tabel "pengguna" (entitas PENGGUNA pada ERD).
 * Dipakai untuk login. Ada 3 peran: admin, pelapor, teknisi.
 */
class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'password_hash', 'peran', 'jenis_pelapor'];
    protected $hidden = ['password_hash'];

    // Kolom password pada ERD bernama password_hash, bukan password
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // Tabel pengguna tidak punya kolom remember_token
    public function getRememberTokenName()
    {
        return '';
    }

    // Nama peran yang ditampilkan di layar
    public function getLabelPeranAttribute(): string
    {
        return match ($this->peran) {
            'admin' => 'Admin (Verifikator)',
            'teknisi' => 'Teknisi',
            default => $this->jenis_pelapor ?? 'Pelapor',
        };
    }

    // Laporan yang diajukan pengguna ini
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_pengguna', 'id_pengguna');
    }

    // Tugas perbaikan yang diterima teknisi ini
    public function tugas()
    {
        return $this->hasMany(Penugasan::class, 'id_teknisi', 'id_pengguna');
    }
}
