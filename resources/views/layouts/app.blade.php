<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('judul', 'Beranda') | {{ config('app.name') }}</title>

    {{-- Bootstrap & CSS lokal (tidak butuh internet) --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>

    {{-- ================= NAVBAR ================= --}}
    <nav class="navbar navbar-expand-lg navbar-kampus shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo" href="{{ route('home') }}">
                <span class="brand-mark">S</span>
                <span>SILAPOR</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @php $pengguna = auth()->user(); @endphp

                        @if ($pengguna->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                                   href="{{ route('admin.laporan.index') }}">Semua Laporan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                                   href="{{ route('admin.pengguna.index') }}">Pengguna</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('laporan.index', 'laporan.show', 'laporan.edit') ? 'active' : '' }}"
                                   href="{{ route('laporan.index') }}">Laporan Saya</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('laporan.create') ? 'active' : '' }}"
                                   href="{{ route('laporan.create') }}">Buat Laporan</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item d-flex align-items-center gap-2 my-2 my-lg-0">
                            <span class="badge rounded-pill text-bg-light">{{ $pengguna->roleLabel() }}</span>
                            <span class="text-white small">Halo, <strong>{{ $pengguna->name }}</strong></span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                               href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item my-2 my-lg-0">
                            <a class="btn btn-sm btn-warning fw-bold px-3" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- ================= KONTEN ================= --}}
    <main class="py-4">
        <div class="container">

            {{-- Pesan sukses setelah aksi (simpan, hapus, login, dll) --}}
            @if (session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            {{-- Pesan gagal --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            {{-- Ringkasan error validasi (kalau ada isian form yang salah) --}}
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Periksa kembali isian kamu:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $pesanError)
                            <li>{{ $pesanError }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('konten')

        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="footer-kampus py-3">
        <div class="container text-center small text-muted">
            &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Sistem Pelaporan Kerusakan Kampus
        </div>
    </footer>

    <script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
