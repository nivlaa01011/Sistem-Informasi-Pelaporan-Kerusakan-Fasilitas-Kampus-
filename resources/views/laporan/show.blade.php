@extends('layouts.app')
@section('judul', 'Detail Laporan')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="judul-halaman mb-0">Detail Laporan</h4>
    <div>
        <a href="{{ route('laporan.index') }}" class="btn btn-light">Kembali</a>
        <a href="{{ route('laporan.cetak', $laporan) }}" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
        @if ($laporan->status_laporan === 'Menunggu')
        <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-outline-secondary">Edit</a>
        <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Hapus laporan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Hapus</button>
        </form>
        @endif
    </div>
</div>

@include('partials.detail-laporan')
@endsection