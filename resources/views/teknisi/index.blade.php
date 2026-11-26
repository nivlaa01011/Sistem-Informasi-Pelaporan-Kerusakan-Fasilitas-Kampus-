@extends('layouts.app')
@section('judul', 'Tugas Saya')

@section('isi')
<h4 class="judul-halaman mb-3">Tugas Saya</h4>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Laporan</th><th>Fasilitas</th><th>Lokasi</th><th>Ditugaskan</th><th>Status Tugas</th><th></th></tr></thead>
            <tbody>
                @forelse ($daftar as $tugas)
                    <tr>
                        <td>{{ $tugas->laporan->kode }}</td>
                        <td>{{ $tugas->laporan->fasilitas->nama_fasilitas }}</td>
                        <td>{{ $tugas->laporan->fasilitas->lokasi->nama_lengkap }}</td>
                        <td>{{ $tugas->waktu_penugasan->format('d-m-Y H:i') }}</td>
                        <td>@include('partials.badge', ['status' => $tugas->status_tugas])</td>
                        <td class="text-end"><a href="{{ route('teknisi.tugas.show', $tugas) }}" class="btn btn-sm btn-outline-primary">Buka</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tugas untuk Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftar->hasPages())
        <div class="card-footer bg-white">{{ $daftar->links() }}</div>
    @endif
</div>
@endsection
