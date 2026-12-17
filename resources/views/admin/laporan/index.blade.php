@extends('layouts.app')
@section('judul', 'Semua Laporan')

@section('isi')
<h4 class="judul-halaman mb-3">Semua Laporan</h4>

{{-- Pencarian dan filter --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                    placeholder="Cari kode (LP-0001), deskripsi, atau nama fasilitas">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id_kategori }}" @selected(request('kategori')==$k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-light" title="Reset">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Cetak rekap PDF (mengikuti pencarian/filter di atas, ditambah rentang tanggal) --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.laporan.cetak') }}" method="GET" target="_blank" class="row g-2 align-items-end">
            <input type="hidden" name="cari" value="{{ request('cari') }}">
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="col-md-3">
                <label for="dari" class="form-label mb-1">Cetak dari tanggal</label>
                <input type="date" name="dari" id="dari" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="sampai" class="form-label mb-1">Sampai tanggal</label>
                <input type="date" name="sampai" id="sampai" class="form-control">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-danger w-100"><i class="bi bi-file-earmark-pdf"></i> Cetak Rekap PDF</button>
            </div>
            <div class="col-md-12 small text-muted">Hasil cetak mengikuti pencarian, kategori, dan status yang sedang dipilih di atas. Kosongkan tanggal untuk mencetak semua.</div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelapor</th>
                    <th>Fasilitas</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $laporan)
                <tr>
                    <td>{{ $laporan->kode }}</td>
                    <td>{{ $laporan->pelapor->nama }}</td>
                    <td>{{ $laporan->fasilitas->nama_fasilitas }}</td>
                    <td>{{ $laporan->fasilitas->kategori->nama_kategori }}</td>
                    <td>{{ $laporan->tanggal_lapor->format('d-m-Y') }}</td>
                    <td>@include('partials.badge', ['status' => $laporan->status_laporan])</td>
                    <td class="text-end"><a href="{{ route('admin.laporan.show', $laporan) }}" class="btn btn-sm btn-outline-primary">Kelola</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada laporan yang ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftar->hasPages())
    <div class="card-footer bg-white">{{ $daftar->links() }}</div>
    @endif
</div>
@endsection