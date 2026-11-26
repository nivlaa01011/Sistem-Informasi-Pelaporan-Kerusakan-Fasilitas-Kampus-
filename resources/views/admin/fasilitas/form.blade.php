@extends('layouts.app')
@section('judul', $item->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('isi')
<h4 class="judul-halaman mb-3">{{ $item->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('admin.fasilitas.update', $item) : route('admin.fasilitas.store') }}" method="POST">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="kode_fasilitas" class="form-label">Kode fasilitas <span class="text-danger">*</span></label>
                <input type="text" name="kode_fasilitas" id="kode_fasilitas" value="{{ old('kode_fasilitas', $item->kode_fasilitas) }}"
                       class="form-control @error('kode_fasilitas') is-invalid @enderror" placeholder="Contoh: AC-A301-01">
                @error('kode_fasilitas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="nama_fasilitas" class="form-label">Nama fasilitas <span class="text-danger">*</span></label>
                <input type="text" name="nama_fasilitas" id="nama_fasilitas" value="{{ old('nama_fasilitas', $item->nama_fasilitas) }}"
                       class="form-control @error('nama_fasilitas') is-invalid @enderror" placeholder="Contoh: AC Split 1 PK">
                @error('nama_fasilitas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select name="id_kategori" id="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $item->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="id_lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                <select name="id_lokasi" id="id_lokasi" class="form-select @error('id_lokasi') is-invalid @enderror">
                    <option value="">-- Pilih lokasi --</option>
                    @foreach ($daftarLokasi as $l)
                        <option value="{{ $l->id_lokasi }}" @selected(old('id_lokasi', $item->id_lokasi) == $l->id_lokasi)>{{ $l->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('id_lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
