<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $timestamps = false;

    // Daftar status laporan yang dipakai di seluruh aplikasi
    public const STATUS = ['Menunggu', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'];

    protected $fillable = [
        'id_pengguna', 'id_fasilitas', 'id_verifikator', 'deskripsi_kerusakan',
        'detail_lokasi', 'tanggal_lapor', 'status_laporan', 'catatan_verifikasi',
    ];

    protected $casts = [
        'tanggal_lapor' => 'datetime',
    ];

    // Kode laporan dibuat dari id, contoh: LP-0001
    public function getKodeAttribute(): string
    {
        return 'LP-'.str_pad((string) $this->id_laporan, 4, '0', STR_PAD_LEFT);
    }

    // Pelapor yang mengajukan laporan
    public function pelapor()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // Verifikator (admin) yang memeriksa laporan
    public function verifikator()
    {
        return $this->belongsTo(Pengguna::class, 'id_verifikator', 'id_pengguna');
    }

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'id_fasilitas', 'id_fasilitas');
    }

    public function lampiran()
    {
        return $this->hasMany(Lampiran::class, 'id_laporan', 'id_laporan');
    }

    public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'id_laporan', 'id_laporan');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatStatus::class, 'id_laporan', 'id_laporan');
    }

    // Mencatat perubahan status ke tabel riwayat_status
    public function catatRiwayat(?string $sebelum, string $sesudah, int $idPengguna, ?string $catatan = null): void
    {
        $this->riwayat()->create([
            'id_pengguna' => $idPengguna,
            'status_sebelum' => $sebelum,
            'status_sesudah' => $sesudah,
            'waktu_perubahan' => now(),
            'catatan' => $catatan,
        ]);
    }
}
