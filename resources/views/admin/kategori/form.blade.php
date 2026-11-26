@extends('layouts.app')
@section('judul', $item->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('isi')
<h4 class="judul-halaman mb-3">{{ $item->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('admin.kategori.update', $item) : route('admin.kategori.store') }}" method="POST">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori) }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror">
                @error('nama_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <input type="text" name="deskripsi" id="deskripsi" value="{{ old('deskripsi', $item->deskripsi) }}"
                       class="form-control @error('deskripsi') is-invalid @enderror">
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
