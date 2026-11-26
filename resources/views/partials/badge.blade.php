{{-- Label berwarna untuk status. Pemakaian: @include('partials.badge', ['status' => $laporan->status_laporan]) --}}
@php
    $warna = [
        'Menunggu' => 'warning text-dark',
        'Diverifikasi' => 'info text-dark',
        'Diproses' => 'primary',
        'Selesai' => 'success',
        'Ditolak' => 'danger',
        'Ditugaskan' => 'secondary',
        'Dikerjakan' => 'primary',
        'Dialihkan' => 'dark',
    ];
@endphp
<span class="badge bg-{{ $warna[$status] ?? 'secondary' }}">{{ $status }}</span>
