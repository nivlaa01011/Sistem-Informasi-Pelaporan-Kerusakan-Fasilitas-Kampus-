@extends('layouts.app')
@section('judul', 'Buat Laporan')

@section('isi')
<h4 class="judul-halaman mb-3">Buat Laporan Kerusakan</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('laporan._form')
            <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i> Kirim Laporan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
