@extends('layouts.app')
@section('judul', 'Lokasi')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="judul-halaman mb-0">Lokasi Fasilitas</h4>
    <a href="{{ route('admin.lokasi.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah Lokasi</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Gedung</th><th>Lantai</th><th>Ruangan</th><th>Jumlah Fasilitas</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->nama_gedung }}</td>
                        <td>{{ $item->lantai }}</td>
                        <td>{{ $item->nama_ruangan }}</td>
                        <td>{{ $item->fasilitas_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.lokasi.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.lokasi.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada lokasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftar->hasPages())
        <div class="card-footer bg-white">{{ $daftar->links() }}</div>
    @endif
</div>
@endsection
