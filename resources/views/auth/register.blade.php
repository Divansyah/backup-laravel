@extends('layouts.app')

@section('judul', 'Daftar')

@section('konten')
    <div class="auth-wrapper">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="auth-icon mb-3">S</div>
                    <h1 class="h4 fw-bold mb-1">Daftar Akun SILAPOR</h1>
                    <p class="text-muted small mb-0">Buat akun untuk mulai melaporkan kerusakan fasilitas kampus.</p>
                </div>

                <form action="{{ route('register.proses') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Contoh: Budi Santoso"
                               autocomplete="name"
                               autofocus
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@kampus.test"
                               autocomplete="email"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Peran</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                                @foreach (config('laporan.role_pendaftaran') as $role)
                                    <option value="{{ $role }}" {{ old('role', 'mahasiswa') === $role ? 'selected' : '' }}>
                                        {{ config('laporan.roles.'.$role) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nomor_induk" class="form-label fw-semibold">
                                Nomor Induk <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <input type="text"
                                   id="nomor_induk"
                                   name="nomor_induk"
                                   value="{{ old('nomor_induk') }}"
                                   class="form-control @error('nomor_induk') is-invalid @enderror"
                                   placeholder="NIM / NIP / No. Karyawan">
                            @error('nomor_induk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ketik ulang password"
                               autocomplete="new-password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
