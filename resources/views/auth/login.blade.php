<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LaporKampus</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <div class="halaman-login">
        <div class="kartu-login">
            <div class="text-center text-white mb-3">
                <i class="bi bi-building-gear" style="font-size:2.5rem"></i>
                <h3 class="fw-bold mb-0">LaporKampus</h3>
                <div class="small">Sistem Informasi Pelaporan Kerusakan Fasilitas Kampus</div>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    @include('partials.alert')

                    <form action="{{ route('login.proses') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" autofocus>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <hr>
                    <div class="small text-muted">
                        <strong>Akun demo</strong> (password: <code>password123</code>)<br>
                        Mahasiswa: mahasiswa@laporkampus.test<br>
                        Admin: admin@laporkampus.test<br>
                        Teknisi: teknisi@laporkampus.test
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>