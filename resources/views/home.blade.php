@extends('layouts.app')

@section('judul', 'Beranda')

@section('konten')
    @php
        $langkah = [
            ['Kirim laporan', 'Isi judul, kategori, lokasi, deskripsi, dan foto bila ada.'],
            ['Admin menindaklanjuti', 'Pihak kampus mengecek laporan lalu mengubah statusnya.'],
            ['Cek status & tanggapan', 'Pantau apakah laporan masih menunggu, diproses, selesai, atau ditolak.'],
        ];
        $fitur = [
            ['📝', 'Lapor Cepat', 'Cukup isi formulir singkat: judul, kategori, lokasi, deskripsi, dan foto kerusakan (opsional).'],
            ['🔎', 'Status Jelas', 'Setiap laporan punya status: menunggu, diproses, selesai, atau ditolak.'],
            ['💬', 'Tanggapan Admin', 'Pihak kampus bisa menuliskan tanggapan, misalnya jadwal pengecekan atau alasan laporan ditolak.'],
        ];
    @endphp

    {{-- Hero --}}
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
                    @foreach ($langkah as $i => [$judul, $teks])
                        <div class="d-flex gap-3 {{ $loop->last ? '' : 'mb-3' }}">
                            <span class="step-number">{{ $i + 1 }}</span>
                            <div>
                                <div class="fw-semibold">{{ $judul }}</div>
                                <div class="small text-white-50">{{ $teks }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="row g-3 mb-4">
        @foreach ($fitur as [$ikon, $judul, $teks])
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">{{ $ikon }}</div>
                        <h2 class="h6 fw-bold">{{ $judul }}</h2>
                        <p class="text-muted small mb-0">{{ $teks }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Ajakan --}}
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
