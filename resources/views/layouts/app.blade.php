<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') - LaporKampus</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    @php $pengguna = auth()->user(); @endphp
    <div class="d-flex">

        {{-- Sidebar: di layar kecil menjadi menu geser (offcanvas) --}}
        <aside class="sidebar offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" id="sidebar">
            <div class="merek d-flex justify-content-between align-items-center">
                <span><i class="bi bi-building-gear me-2"></i>LaporKampus</span>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
            </div>

            <nav class="nav flex-column flex-grow-1 py-2">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if ($pengguna->peran === 'pelapor')
                <div class="menu-judul">Laporan</div>
                <a class="nav-link {{ request()->routeIs('laporan.index', 'laporan.show', 'laporan.edit') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                    <i class="bi bi-journal-text"></i> Laporan Saya
                </a>
                <a class="nav-link {{ request()->routeIs('laporan.create') ? 'active' : '' }}" href="{{ route('laporan.create') }}">
                    <i class="bi bi-plus-circle"></i> Buat Laporan
                </a>
                @endif

                @if ($pengguna->peran === 'admin')
                <div class="menu-judul">Laporan</div>
                <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-journal-check"></i> Semua Laporan
                </a>
                <div class="menu-judul">Data Master</div>
                <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a class="nav-link {{ request()->routeIs('admin.lokasi.*') ? 'active' : '' }}" href="{{ route('admin.lokasi.index') }}">
                    <i class="bi bi-geo-alt"></i> Lokasi
                </a>
                <a class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}" href="{{ route('admin.fasilitas.index') }}">
                    <i class="bi bi-box-seam"></i> Fasilitas
                </a>
                @endif

                @if ($pengguna->peran === 'teknisi')
                <div class="menu-judul">Tugas</div>
                <a class="nav-link {{ request()->routeIs('teknisi.tugas.*') ? 'active' : '' }}" href="{{ route('teknisi.tugas.index') }}">
                    <i class="bi bi-tools"></i> Tugas Saya
                </a>
                @endif
            </nav>

            <div class="pengguna-box">
                <div class="fw-semibold">{{ $pengguna->nama }}</div>
                <div class="small text-blue mb-2">{{ $pengguna->label_peran }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-dark w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Isi halaman --}}
        <div class="konten flex-grow-1">
            <div class="d-lg-none bg-white border-bottom p-2 d-flex align-items-center">
                <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <strong class="text-primary">LaporKampus</strong>
            </div>

            <div class="p-3 p-md-4">
                @include('partials.alert')
                @yield('isi')
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>