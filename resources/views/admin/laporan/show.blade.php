@extends('layouts.app')
@section('judul', 'Kelola Laporan')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="judul-halaman mb-0">Kelola Laporan</h4>
    <a href="{{ route('admin.laporan.cetak-detail', $laporan) }}" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
    <a href="{{ route('admin.laporan.index') }}" class="btn btn-light">Kembali</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        @include('partials.detail-laporan')
    </div>

    <div class="col-lg-5">
        {{-- Form ubah status + catatan petugas --}}
        <div class="card mb-3">
            <div class="card-header">Ubah Status dan Catatan Petugas</div>
            <div class="card-body">
                <form action="{{ route('admin.laporan.status', $laporan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="status_laporan" class="form-label">Status laporan</label>
                        <select name="status_laporan" id="status_laporan" class="form-select @error('status_laporan') is-invalid @enderror">
                            @foreach ($daftarStatus as $s)
                            <option value="{{ $s }}" @selected(old('status_laporan', $laporan->status_laporan) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="catatan_verifikasi" class="form-label">Catatan petugas</label>
                        <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="3"
                            class="form-control @error('catatan_verifikasi') is-invalid @enderror">{{ old('catatan_verifikasi', $laporan->catatan_verifikasi) }}</textarea>
                        @error('catatan_verifikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                </form>
            </div>
        </div>

        {{-- Form tugaskan teknisi --}}
        <div class="card">
            <div class="card-header">Tugaskan Teknisi</div>
            <div class="card-body">
                @if (in_array($laporan->status_laporan, ['Diverifikasi', 'Diproses']))
                <form action="{{ route('admin.laporan.tugas', $laporan) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_teknisi" class="form-label">Pilih teknisi</label>
                        <select name="id_teknisi" id="id_teknisi" class="form-select @error('id_teknisi') is-invalid @enderror">
                            <option value="">-- Pilih teknisi --</option>
                            @foreach ($daftarTeknisi as $t)
                            <option value="{{ $t->id_pengguna }}" @selected(old('id_teknisi')==$t->id_pengguna)>{{ $t->nama }}</option>
                            @endforeach
                        </select>
                        @error('id_teknisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-person-gear me-1"></i> Beri Tugas</button>
                </form>
                @else
                <div class="text-muted">
                    Teknisi dapat ditugaskan setelah status laporan diubah menjadi <strong>Diverifikasi</strong>.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection