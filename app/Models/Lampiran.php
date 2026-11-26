<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $table = 'lampiran';
    protected $primaryKey = 'id_lampiran';
    public $timestamps = false;

    protected $fillable = ['id_laporan', 'jenis_bukti', 'jenis_media', 'nama_file', 'url_file'];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }
}
