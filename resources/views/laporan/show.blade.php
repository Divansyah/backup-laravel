@extends('layouts.app')

@section('judul', 'Detail Laporan')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('laporan.index') }}" class="text-decoration-none small fw-semibold">&larr; Kembali ke Laporan Saya</a>

        @if ($laporan->bisaDiubahPelapor())
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-outline-primary">Edit Laporan</a>

                <form action="{{ route('laporan.destroy', $laporan) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </div>
        @endif
    </div>

    <div class="row g-4">
        {{-- ================= DETAIL LAPORAN ================= --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <div class="text-muted small mb-1">Laporan #{{ $laporan->id }}</div>
                            <h1 class="h4 fw-bold mb-0">{{ $laporan->judul }}</h1>
                        </div>
                        <span class="badge rounded-pill text-bg-{{ $laporan->statusWarna() }} fs-6">
                            {{ $laporan->statusLabel() }}
                        </span>
                    </div>

                    <div class="mb-4" style="white-space: pre-line;">{{ $laporan->deskripsi }}</div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-muted small">Kategori</div>
                            <div class="fw-semibold">{{ $laporan->kategori }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small">Lokasi</div>
                            <div class="fw-semibold">{{ $laporan->lokasi }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small">Tanggal Lapor</div>
                            <div class="fw-semibold">{{ $laporan->created_at->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small">Terakhir Diperbarui</div>
                            <div class="fw-semibold">{{ $laporan->updated_at->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    @if ($laporan->foto)
                        <hr class="my-4">
                        <h2 class="h6 fw-bold mb-2">Foto Kerusakan</h2>
                        <a href="{{ $laporan->fotoUrl() }}" target="_blank" rel="noopener">
                            <img src="{{ $laporan->fotoUrl() }}" alt="Foto kerusakan" class="img-fluid rounded-3 border preview-foto">
                        </a>
                        <div class="form-text">Klik foto untuk membuka ukuran penuh.</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= SIDEBAR ================= --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Informasi Pelapor</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $laporan->user->name }}</div>
                    <div class="small text-muted mb-2">{{ $laporan->user->roleLabel() }}</div>
                    @if ($laporan->user->nomor_induk)
                        <div class="small text-muted">Nomor Induk: {{ $laporan->user->nomor_induk }}</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Tanggapan Admin Kampus</div>
                <div class="card-body">
                    @if ($laporan->tanggapan)
                        <div style="white-space: pre-line;">{{ $laporan->tanggapan }}</div>
                    @else
                        <p class="text-muted small mb-0">
                            Belum ada tanggapan dari admin kampus. Silakan cek halaman ini lagi nanti.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
