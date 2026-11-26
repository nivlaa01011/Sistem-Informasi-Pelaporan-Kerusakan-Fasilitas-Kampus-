<?php

// Pesan validasi dalam Bahasa Indonesia
return [
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi jika :other bernilai :value.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'unique' => ':attribute sudah digunakan.',
    'in' => ':attribute yang dipilih tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'uploaded' => ':attribute gagal diunggah. Pastikan ukuran file tidak melebihi batas.',
    'integer' => ':attribute harus berupa angka bulat.',
    'date' => ':attribute bukan tanggal yang valid.',
    'max' => [
        'array' => ':attribute tidak boleh lebih dari :max item.',
        'file' => ':attribute tidak boleh lebih dari :max kilobita.',
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'array' => ':attribute minimal :min item.',
        'file' => ':attribute minimal :min kilobita.',
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],

    'custom' => [],

    // Nama kolom yang tampil lebih ramah di pesan error
    'attributes' => [
        'email' => 'Email',
        'password' => 'Password',
        'id_fasilitas' => 'Fasilitas',
        'deskripsi_kerusakan' => 'Deskripsi kerusakan',
        'detail_lokasi' => 'Detail lokasi',
        'foto' => 'Foto',
        'status_laporan' => 'Status laporan',
        'catatan_verifikasi' => 'Catatan petugas',
        'id_teknisi' => 'Teknisi',
        'status_tugas' => 'Status tugas',
        'catatan_perbaikan' => 'Catatan perbaikan',
        'nama_kategori' => 'Nama kategori',
        'deskripsi' => 'Deskripsi',
        'nama_gedung' => 'Nama gedung',
        'lantai' => 'Lantai',
        'nama_ruangan' => 'Nama ruangan',
        'id_kategori' => 'Kategori',
        'id_lokasi' => 'Lokasi',
        'kode_fasilitas' => 'Kode fasilitas',
        'nama_fasilitas' => 'Nama fasilitas',
    ],
];
