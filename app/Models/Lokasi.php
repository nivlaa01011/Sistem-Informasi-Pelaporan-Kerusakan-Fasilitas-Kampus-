<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'id_lokasi';
    public $timestamps = false;

    protected $fillable = ['nama_gedung', 'lantai', 'nama_ruangan'];

    // Contoh: "Gedung A - Lantai 3 - Ruang 301"
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama_gedung.' - Lantai '.$this->lantai.' - '.$this->nama_ruangan;
    }

    // Satu lokasi punya banyak fasilitas
    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class, 'id_lokasi', 'id_lokasi');
    }
}
