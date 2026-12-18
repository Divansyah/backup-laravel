@extends('layouts.app')

@section('judul', 'Beranda')

@section('konten')
    {{-- ================= HERO ================= --}}
    <section class="hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill badge-soft mb-3">Sistem Pelaporan Kerusakan Kampus</span>
                <h1 class="display-6 fw-bold mb-3">Laporkan kerusakan fasilitas kampus dengan mudah.</h1>
                <p class="lead mb-4">
                    SILAPOR adalah tempat mahasiswa, staff, dan karyawan melaporkan kerusakan fasilitas kampus.
                    Pihak kampus akan menindaklanjuti laporanmu, dan kamu bisa mengecek statusnya kapan saja.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.laporan.index') }}" class="btn btn-warning fw-bold px-4">Semua Laporan</a>
                        @else
                            <a href="{{ route('laporan.index') }}" class="btn btn-warning fw-bold px-4">Laporan Saya</a>
                            <a href="{{ route('laporan.create') }}" class="btn btn-outline-light px-4">Buat Laporan</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-warning fw-bold px-4">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light px-4">Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="fw-bold mb-3">Alur pelaporan</div>

                    <div class="d-flex gap-3 mb-3">
                        <span class="step-number">1</span>
                        <div>
                            <div class="fw-semibold">Kirim laporan</div>
                            <div class="small text-white-50">Isi judul, kategori, lokasi, deskripsi, dan foto bila ada.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-3">
                        <span class="step-number">2</span>
                        <div>
                            <div class="fw-semibold">Admin menindaklanjuti</div>
                            <div class="small text-white-50">Pihak kampus mengecek laporan lalu mengubah statusnya.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <span class="step-number">3</span>
                        <div>
                            <div class="fw-semibold">Cek status &amp; tanggapan</div>
                            <div class="small text-white-50">Pantau apakah laporan masih menunggu, diproses, selesai, atau ditolak.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FITUR ================= --}}
    <section class="mb-4">
        <div class="text-center mb-4">
            <h2 class="h4 fw-bold mb-1">Sederhana, jelas, dan mudah dipantau</h2>
            <p class="text-muted mb-0">Tidak perlu aplikasi tambahan. Cukup buka website ini.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">📝</div>
                        <h3 class="h6 fw-bold">Lapor Cepat</h3>
                        <p class="text-muted small mb-0">
                            Cukup isi formulir singkat: judul, kategori, lokasi, deskripsi, dan foto kerusakan (opsional).
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">🔎</div>
                        <h3 class="h6 fw-bold">Status Jelas</h3>
                        <p class="text-muted small mb-0">
                            Setiap laporan punya status: menunggu, diproses, selesai, atau ditolak. Kamu bisa mengeceknya kapan saja.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">💬</div>
                        <h3 class="h6 fw-bold">Tanggapan Admin</h3>
                        <p class="text-muted small mb-0">
                            Pihak kampus dapat menuliskan tanggapan, misalnya jadwal pengecekan atau alasan laporan ditolak.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= KATEGORI ================= --}}
    <section class="mb-4">
        <div class="card">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-4">
                        <h2 class="h5 fw-bold mb-1">Kategori kerusakan</h2>
                        <p class="text-muted small mb-0">Pilih kategori yang paling sesuai saat membuat laporan.</p>
                    </div>
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach (config('laporan.kategori') as $kategori)
                                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">{{ $kategori }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= AJAKAN ================= --}}
    <section class="card">
        <div class="card-body p-4 text-center">
            <h2 class="h5 fw-bold">Menemukan kerusakan fasilitas di kampus?</h2>
            <p class="text-muted mb-3">Sampaikan lewat SILAPOR agar bisa segera ditindaklanjuti oleh pihak kampus.</p>

            @auth
                <a href="{{ route('laporan.create') }}" class="btn btn-primary px-4">Buat Laporan Sekarang</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary px-4">Masuk untuk Melapor</a>
            @endauth
        </div>
    </section>
@endsection
