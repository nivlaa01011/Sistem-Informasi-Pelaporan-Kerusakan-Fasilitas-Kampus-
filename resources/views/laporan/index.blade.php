@extends('layouts.app')
@section('judul', 'Laporan Saya')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="judul-halaman mb-0">Laporan Saya</h4>
    <a href="{{ route('laporan.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Buat Laporan</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th>Kode</th><th>Fasilitas</th><th>Deskripsi</th><th>Tanggal</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($daftar as $laporan)
                    <tr>
                        <td>{{ $laporan->kode }}</td>
                        <td>{{ $laporan->fasilitas->nama_fasilitas }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($laporan->deskripsi_kerusakan, 50) }}</td>
                        <td>{{ $laporan->tanggal_lapor->format('d-m-Y') }}</td>
                        <td>@include('partials.badge', ['status' => $laporan->status_laporan])</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @if ($laporan->status_laporan === 'Menunggu')
                                <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftar->hasPages())
        <div class="card-footer bg-white">{{ $daftar->links() }}</div>
    @endif
</div>
@endsection
