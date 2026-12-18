@extends('layouts.app')

@section('judul', 'Buat Laporan')

@section('konten')
    <div class="mb-3">
        <a href="{{ route('laporan.index') }}" class="text-decoration-none small fw-semibold">&larr; Kembali ke Laporan Saya</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Form Laporan Kerusakan</div>
                <div class="card-body p-4">
                    @include('laporan._form')
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">Tips melapor</h2>
                    <ul class="small text-muted ps-3 mb-0">
                        <li class="mb-2">Tulis judul yang singkat dan jelas, misalnya "Lampu ruang A201 mati".</li>
                        <li class="mb-2">Sebutkan lokasi sedetail mungkin: gedung, lantai, dan ruangan.</li>
                        <li class="mb-2">Jelaskan kondisi kerusakan dengan bahasa sendiri.</li>
                        <li class="mb-2">Lampirkan foto jika ada, supaya petugas lebih mudah mengecek.</li>
                        <li>Setelah dikirim, laporan berstatus <strong>Menunggu</strong> sampai admin menindaklanjutinya.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
