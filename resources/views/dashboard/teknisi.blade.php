@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
<h4 class="judul-halaman mb-3">Dashboard Teknisi</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan"><div class="card-body">
            <div class="text-muted">Total Tugas</div><div class="angka">{{ $total }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan kuning"><div class="card-body">
            <div class="text-muted">Tugas Baru</div><div class="angka">{{ $baru }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan biru-muda"><div class="card-body">
            <div class="text-muted">Dikerjakan</div><div class="angka">{{ $dikerjakan }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan hijau"><div class="card-body">
            <div class="text-muted">Selesai</div><div class="angka">{{ $selesai }}</div>
        </div></div>
    </div>
</div>

<a href="{{ route('teknisi.tugas.index') }}" class="btn btn-primary"><i class="bi bi-tools me-1"></i> Lihat Tugas Saya</a>
@endsection
