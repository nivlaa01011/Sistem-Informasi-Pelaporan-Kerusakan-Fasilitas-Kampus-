<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $laporan->kode }}</title>
    @include('cetak._gaya')
</head>
<body>
@include('cetak._kop')

<h1>Laporan Kerusakan {{ $laporan->kode }}</h1>
<span class="badge {{ $laporan->status_laporan }}">{{ $laporan->status_laporan }}</span>

<h2>Data Laporan</h2>
<table class="info">
    <tr><td class="label">Pelapor</td><td>{{ $laporan->pelapor->nama }} ({{ $laporan->pelapor->jenis_pelapor ?? 'Pelapor' }})</td></tr>
    <tr><td class="label">Tanggal lapor</td><td>{{ $laporan->tanggal_lapor->format('d-m-Y H:i') }}</td></tr>
    <tr><td class="label">Kategori</td><td>{{ $laporan->fasilitas->kategori->nama_kategori }}</td></tr>
    <tr><td class="label">Fasilitas</td><td>{{ $laporan->fasilitas->nama_fasilitas }} ({{ $laporan->fasilitas->kode_fasilitas }})</td></tr>
    <tr><td class="label">Lokasi</td><td>{{ $laporan->fasilitas->lokasi->nama_lengkap }}</td></tr>
    <tr><td class="label">Detail lokasi</td><td>{{ $laporan->detail_lokasi ?: '-' }}</td></tr>
    <tr><td class="label">Deskripsi kerusakan</td><td>{!! nl2br(e($laporan->deskripsi_kerusakan)) !!}</td></tr>
    <tr><td class="label">Catatan petugas</td><td>{{ $laporan->catatan_verifikasi ?: '-' }}</td></tr>
    <tr><td class="label">Diverifikasi oleh</td><td>{{ $laporan->verifikator->nama ?? '-' }}</td></tr>
</table>

{{-- Foto: dibaca langsung dari folder storage (bukan lewat URL) supaya pasti tampil di PDF --}}
@php
    $foto = $laporan->lampiran->filter(fn ($l) => is_file(public_path('storage/'.$l->url_file)));
@endphp
@if ($foto->isNotEmpty())
    <h2>Foto Kerusakan</h2>
    @foreach ($foto as $lampiran)
        <div style="margin-bottom:6px">
            <img class="foto" src="{{ public_path('storage/'.$lampiran->url_file) }}" alt="{{ $lampiran->nama_file }}">
            <div class="kecil">{{ $lampiran->nama_file }}</div>
        </div>
    @endforeach
@endif

@if ($laporan->penugasan->isNotEmpty())
    <h2>Penugasan Teknisi</h2>
    <table class="data">
        <thead>
            <tr><th>Teknisi</th><th>Ditugaskan</th><th>Status</th><th>Selesai</th><th>Catatan perbaikan</th></tr>
        </thead>
        <tbody>
            @foreach ($laporan->penugasan as $tugas)
                <tr>
                    <td>{{ $tugas->teknisi->nama }}</td>
                    <td>{{ $tugas->waktu_penugasan->format('d-m-Y H:i') }}</td>
                    <td><span class="badge {{ $tugas->status_tugas }}">{{ $tugas->status_tugas }}</span></td>
                    <td>{{ $tugas->waktu_selesai ? $tugas->waktu_selesai->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $tugas->catatan_perbaikan ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h2>Riwayat Status</h2>
<table class="data">
    <thead>
        <tr><th>Waktu</th><th>Perubahan status</th><th>Oleh</th><th>Catatan</th></tr>
    </thead>
    <tbody>
        @foreach ($laporan->riwayat as $riwayat)
            <tr>
                <td>{{ $riwayat->waktu_perubahan->format('d-m-Y H:i') }}</td>
                <td>
                    @if ($riwayat->status_sebelum)
                        {{ $riwayat->status_sebelum }} &rarr;
                    @endif
                    <strong>{{ $riwayat->status_sesudah }}</strong>
                </td>
                <td>{{ $riwayat->pengguna->nama }}</td>
                <td>{{ $riwayat->catatan ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@include('cetak._kaki')
</body>
</html>
