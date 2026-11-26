<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = ['nama_kategori', 'deskripsi'];

    // Satu kategori punya banyak fasilitas
    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class, 'id_kategori', 'id_kategori');
    }
}
