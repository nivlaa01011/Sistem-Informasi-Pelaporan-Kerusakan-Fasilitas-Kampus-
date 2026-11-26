@extends('layouts.app')
@section('judul', $item->exists ? 'Edit Lokasi' : 'Tambah Lokasi')

@section('isi')
<h4 class="judul-halaman mb-3">{{ $item->exists ? 'Edit Lokasi' : 'Tambah Lokasi' }}</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('admin.lokasi.update', $item) : route('admin.lokasi.store') }}" method="POST">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="nama_gedung" class="form-label">Nama gedung <span class="text-danger">*</span></label>
                <input type="text" name="nama_gedung" id="nama_gedung" value="{{ old('nama_gedung', $item->nama_gedung) }}"
                       class="form-control @error('nama_gedung') is-invalid @enderror" placeholder="Contoh: Gedung A">
                @error('nama_gedung')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="lantai" class="form-label">Lantai <span class="text-danger">*</span></label>
                <input type="text" name="lantai" id="lantai" value="{{ old('lantai', $item->lantai) }}"
                       class="form-control @error('lantai') is-invalid @enderror" placeholder="Contoh: 3">
                @error('lantai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="nama_ruangan" class="form-label">Nama ruangan <span class="text-danger">*</span></label>
                <input type="text" name="nama_ruangan" id="nama_ruangan" value="{{ old('nama_ruangan', $item->nama_ruangan) }}"
                       class="form-control @error('nama_ruangan') is-invalid @enderror" placeholder="Contoh: Ruang 301">
                @error('nama_ruangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.lokasi.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
