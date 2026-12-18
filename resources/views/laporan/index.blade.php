@extends('layouts.app')

@section('judul', 'Laporan Saya')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Laporan Saya</h1>
            <p class="text-muted mb-0">Halo, {{ auth()->user()->name }}! Berikut ringkasan dan daftar laporanmu.</p>
        </div>
        <a href="{{ route('laporan.create') }}" class="btn btn-primary">+ Buat Laporan</a>
    </div>

    {{-- ================= KARTU RINGKASAN ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary-emphasis">📋</div>
                    <div>
                        <div class="text-muted small">Total Laporan</div>
                        <div class="stat-number">{{ $ringkasan['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning-emphasis">⏳</div>
                    <div>
                        <div class="text-muted small">Menunggu</div>
                        <div class="stat-number">{{ $ringkasan['menunggu'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info-subtle text-info-emphasis">🔧</div>
                    <div>
                        <div class="text-muted small">Diproses</div>
                        <div class="stat-number">{{ $ringkasan['diproses'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success-emphasis">✅</div>
                    <div>
                        <div class="text-muted small">Selesai</div>
                        <div class="stat-number">{{ $ringkasan['selesai'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= DAFTAR LAPORAN ================= --}}
    <div class="card">
        <div class="card-body p-0">
            @if ($laporan->isEmpty())
                <div class="text-center p-5">
                    <div class="fs-1 mb-2">📭</div>
                    <h2 class="h6 fw-bold">Belum ada laporan</h2>
                    <p class="text-muted small mb-3">Yuk, laporkan kerusakan fasilitas kampus yang kamu temukan.</p>
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm px-3">Buat Laporan</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Judul &amp; Lokasi</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal Lapor</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporan as $item)
                                <tr>
                                    <td class="text-muted small">#{{ $item->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->judul }}</div>
                                        <div class="text-muted small">{{ $item->lokasi }}</div>
                                    </td>
                                    <td class="small">{{ $item->kategori }}</td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-{{ $item->statusWarna() }}">
                                            {{ $item->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-muted small text-nowrap">
                                        {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>

                                        @if ($item->bisaDiubahPelapor())
                                            <a href="{{ route('laporan.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($laporan->hasPages())
            <div class="card-footer bg-white border-0 pt-0">
                {{ $laporan->links() }}
            </div>
        @endif
    </div>
@endsection
