@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
<h4 class="judul-halaman mb-3">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan"><div class="card-body">
            <div class="text-muted">Total Laporan</div><div class="angka">{{ $total }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan kuning"><div class="card-body">
            <div class="text-muted">Menunggu</div><div class="angka">{{ $menunggu }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan biru-muda"><div class="card-body">
            <div class="text-muted">Diverifikasi / Diproses</div><div class="angka">{{ $diproses }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kartu-ringkasan hijau"><div class="card-body">
            <div class="text-muted">Selesai</div><div class="angka">{{ $selesai }}</div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Laporan Terbaru</span>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Kode</th><th>Pelapor</th><th>Fasilitas</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($terbaru as $laporan)
                    <tr>
                        <td>{{ $laporan->kode }}</td>
                        <td>{{ $laporan->pelapor->nama }}</td>
                        <td>{{ $laporan->fasilitas->nama_fasilitas }}</td>
                        <td>{{ $laporan->tanggal_lapor->format('d-m-Y') }}</td>
                        <td>@include('partials.badge', ['status' => $laporan->status_laporan])</td>
                        <td class="text-end"><a href="{{ route('admin.laporan.show', $laporan) }}" class="btn btn-sm btn-outline-primary">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
