<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    protected $table = 'penugasan';
    protected $primaryKey = 'id_penugasan';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan', 'id_pemberi', 'id_teknisi', 'waktu_penugasan',
        'status_tugas', 'waktu_selesai', 'catatan_perbaikan',
    ];

    protected $casts = [
        'waktu_penugasan' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    // Admin yang memberi tugas
    public function pemberi()
    {
        return $this->belongsTo(Pengguna::class, 'id_pemberi', 'id_pengguna');
    }

    // Teknisi yang menerima tugas
    public function teknisi()
    {
        return $this->belongsTo(Pengguna::class, 'id_teknisi', 'id_pengguna');
    }
}
