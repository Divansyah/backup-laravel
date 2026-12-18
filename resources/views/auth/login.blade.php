@extends('layouts.app')

@section('judul', 'Masuk')

@section('konten')
    <div class="auth-wrapper">
        <div class="card mb-3">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="auth-icon mb-3">S</div>
                    <h1 class="h4 fw-bold mb-1">Masuk ke SILAPOR</h1>
                    <p class="text-muted small mb-0">Gunakan email dan password akun kamu.</p>
                </div>

                <form action="{{ route('login.proses') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@kampus.test"
                               autocomplete="email"
                               autofocus
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
                </p>
            </div>
        </div>

        {{-- Info akun demo, hanya muncul saat aplikasi berjalan di komputer (local) --}}
        @if (app()->environment('local'))
            <div class="card">
                <div class="card-body p-3 small">
                    <div class="fw-bold mb-2">Akun demo (password: <code>password</code>)</div>
                    <ul class="mb-0 ps-3">
                        <li><code>admin@kampus.test</code> &mdash; Admin Kampus</li>
                        <li><code>mahasiswa@kampus.test</code> &mdash; Mahasiswa</li>
                        <li><code>staff@kampus.test</code> &mdash; Staff</li>
                        <li><code>karyawan@kampus.test</code> &mdash; Karyawan</li>
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
