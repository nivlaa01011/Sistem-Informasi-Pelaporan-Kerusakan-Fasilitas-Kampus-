{{-- Detail laporan yang dipakai oleh pelapor, admin, dan teknisi. Butuh variabel $laporan --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $laporan->kode }} &mdash; {{ $laporan->fasilitas->nama_fasilitas }}</span>
        @include('partials.badge', ['status' => $laporan->status_laporan])
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Pelapor</dt>
            <dd class="col-sm-8">{{ $laporan->pelapor->nama }} ({{ $laporan->pelapor->jenis_pelapor ?? 'Pelapor' }})</dd>

            <dt class="col-sm-4">Tanggal lapor</dt>
            <dd class="col-sm-8">{{ $laporan->tanggal_lapor->format('d-m-Y H:i') }}</dd>

            <dt class="col-sm-4">Kategori</dt>
            <dd class="col-sm-8">{{ $laporan->fasilitas->kategori->nama_kategori }}</dd>

            <dt class="col-sm-4">Fasilitas</dt>
            <dd class="col-sm-8">{{ $laporan->fasilitas->nama_fasilitas }} ({{ $laporan->fasilitas->kode_fasilitas }})</dd>

            <dt class="col-sm-4">Lokasi</dt>
            <dd class="col-sm-8">{{ $laporan->fasilitas->lokasi->nama_lengkap }}</dd>

            <dt class="col-sm-4">Detail lokasi</dt>
            <dd class="col-sm-8">{{ $laporan->detail_lokasi ?: '-' }}</dd>

            <dt class="col-sm-4">Deskripsi kerusakan</dt>
            <dd class="col-sm-8">{!! nl2br(e($laporan->deskripsi_kerusakan)) !!}</dd>

            <dt class="col-sm-4">Catatan petugas</dt>
            <dd class="col-sm-8">{{ $laporan->catatan_verifikasi ?: '-' }}</dd>

            <dt class="col-sm-4">Diverifikasi oleh</dt>
            <dd class="col-sm-8">{{ $laporan->verifikator->nama ?? '-' }}</dd>
        </dl>
    </div>
</div>

@if ($laporan->lampiran->isNotEmpty())
    <div class="card mb-3">
        <div class="card-header">Foto Kerusakan</div>
        <div class="card-body">
            @foreach ($laporan->lampiran as $lampiran)
                <div class="mb-2">
                    <a href="{{ asset('storage/'.$lampiran->url_file) }}" target="_blank">
                        <img src="{{ asset('storage/'.$lampiran->url_file) }}" alt="{{ $lampiran->nama_file }}" class="foto-bukti">
                    </a>
                    <div class="small text-muted mt-1">{{ $lampiran->nama_file }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if ($laporan->penugasan->isNotEmpty())
    <div class="card mb-3">
        <div class="card-header">Penugasan Teknisi</div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
                <thead>
                    <tr><th>Teknisi</th><th>Ditugaskan</th><th>Status</th><th>Selesai</th><th>Catatan perbaikan</th></tr>
                </thead>
                <tbody>
                    @foreach ($laporan->penugasan as $tugas)
                        <tr>
                            <td>{{ $tugas->teknisi->nama }}</td>
                            <td>{{ $tugas->waktu_penugasan->format('d-m-Y H:i') }}</td>
                            <td>@include('partials.badge', ['status' => $tugas->status_tugas])</td>
                            <td>{{ $tugas->waktu_selesai ? $tugas->waktu_selesai->format('d-m-Y H:i') : '-' }}</td>
                            <td>{{ $tugas->catatan_perbaikan ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="card mb-3">
    <div class="card-header">Riwayat Status</div>
    <div class="card-body">
        <ul class="garis-waktu">
            @foreach ($laporan->riwayat as $riwayat)
                <li>
                    <div>
                        @if ($riwayat->status_sebelum)
                            @include('partials.badge', ['status' => $riwayat->status_sebelum])
                            <i class="bi bi-arrow-right mx-1"></i>
                        @endif
                        @include('partials.badge', ['status' => $riwayat->status_sesudah])
                    </div>
                    <div class="small text-muted">
                        {{ $riwayat->waktu_perubahan->format('d-m-Y H:i') }} oleh {{ $riwayat->pengguna->nama }}
                    </div>
                    @if ($riwayat->catatan)
                        <div class="small">{{ $riwayat->catatan }}</div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div>
