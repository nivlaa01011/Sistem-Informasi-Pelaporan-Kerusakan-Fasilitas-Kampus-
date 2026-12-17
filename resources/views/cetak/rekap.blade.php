<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Laporan Kerusakan</title>
    @include('cetak._gaya')
</head>
<body>
@include('cetak._kop')

<h1>Rekap Laporan Kerusakan Fasilitas</h1>

{{-- Keterangan filter yang dipakai --}}
<table class="info">
    <tr>
        <td class="label">Periode</td>
        <td>
            @if ($filter['dari'] || $filter['sampai'])
                {{ $filter['dari'] ? $filter['dari']->translatedFormat('d F Y') : 'Awal' }}
                s.d.
                {{ $filter['sampai'] ? $filter['sampai']->translatedFormat('d F Y') : 'Sekarang' }}
            @else
                Semua tanggal
            @endif
        </td>
        <td class="label">Kategori</td>
        <td>{{ $filter['kategori'] ?? 'Semua kategori' }}</td>
    </tr>
    <tr>
        <td class="label">Status</td>
        <td>{{ $filter['status'] ?? 'Semua status' }}</td>
        <td class="label">Kata kunci</td>
        <td>{{ $filter['cari'] !== '' ? $filter['cari'] : '-' }}</td>
    </tr>
</table>

<h2>Daftar Laporan ({{ $daftar->count() }} laporan)</h2>
<table class="data">
    <thead>
        <tr>
            <th style="width:4%">No</th>
            <th style="width:8%">Kode</th>
            <th style="width:9%">Tanggal</th>
            <th style="width:14%">Pelapor</th>
            <th style="width:16%">Fasilitas</th>
            <th style="width:11%">Kategori</th>
            <th style="width:20%">Lokasi</th>
            <th style="width:10%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($daftar as $i => $laporan)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $laporan->kode }}</td>
                <td>{{ $laporan->tanggal_lapor->format('d-m-Y') }}</td>
                <td>{{ $laporan->pelapor->nama }}</td>
                <td>{{ $laporan->fasilitas->nama_fasilitas }}</td>
                <td>{{ $laporan->fasilitas->kategori->nama_kategori }}</td>
                <td>{{ $laporan->fasilitas->lokasi->nama_lengkap }}</td>
                <td><span class="badge {{ $laporan->status_laporan }}">{{ $laporan->status_laporan }}</span></td>
            </tr>
        @empty
            <tr><td colspan="8" class="kosong">Tidak ada laporan pada filter ini.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Ringkasan per Status</h2>
<table class="ringkas">
    <tr>
        @foreach ($perStatus as $status => $jumlah)
            <th>{{ $status }}</th>
        @endforeach
        <th>Total</th>
    </tr>
    <tr>
        @foreach ($perStatus as $status => $jumlah)
            <td>{{ $jumlah }}</td>
        @endforeach
        <td><strong>{{ $daftar->count() }}</strong></td>
    </tr>
</table>
@include('cetak._kaki')
</body>
</html>
