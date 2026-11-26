@extends('layouts.app')
@section('judul', 'Detail Tugas')

@section('isi')
@php $laporan = $tugas->laporan; @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="judul-halaman mb-0">Detail Tugas</h4>
    <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-light">Kembali</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        @include('partials.detail-laporan')
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Update Pekerjaan</span>
                @include('partials.badge', ['status' => $tugas->status_tugas])
            </div>
            <div class="card-body">
                @if (in_array($tugas->status_tugas, ['Selesai', 'Dialihkan']))
                    <div class="text-muted">
                        Tugas ini berstatus <strong>{{ $tugas->status_tugas }}</strong> dan tidak dapat diubah lagi.
                    </div>
                @else
                    <form action="{{ route('teknisi.tugas.update', $tugas) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status_tugas" class="form-label">Status tugas</label>
                            <select name="status_tugas" id="status_tugas" class="form-select @error('status_tugas') is-invalid @enderror">
                                <option value="Dikerjakan" @selected(old('status_tugas', $tugas->status_tugas) === 'Dikerjakan')>Dikerjakan</option>
                                <option value="Selesai" @selected(old('status_tugas') === 'Selesai')>Selesai</option>
                            </select>
                            @error('status_tugas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="catatan_perbaikan" class="form-label">Catatan perbaikan</label>
                            <textarea name="catatan_perbaikan" id="catatan_perbaikan" rows="3"
                                      class="form-control @error('catatan_perbaikan') is-invalid @enderror"
                                      placeholder="Wajib diisi jika status Selesai">{{ old('catatan_perbaikan', $tugas->catatan_perbaikan) }}</textarea>
                            @error('catatan_perbaikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
