@extends('layouts.app')
@section('judul', 'Fasilitas')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="judul-halaman mb-0">Fasilitas Kampus</h4>
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah Fasilitas</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Kode</th><th>Nama Fasilitas</th><th>Kategori</th><th>Lokasi</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->kode_fasilitas }}</td>
                        <td>{{ $item->nama_fasilitas }}</td>
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>{{ $item->lokasi->nama_lengkap }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.fasilitas.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.fasilitas.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftar->hasPages())
        <div class="card-footer bg-white">{{ $daftar->links() }}</div>
    @endif
</div>
@endsection
