@extends('layouts.app')
@section('judul', 'Edit Laporan')

@section('isi')
<h4 class="judul-halaman mb-3">Edit Laporan {{ $laporan->kode }}</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('laporan._form')
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
