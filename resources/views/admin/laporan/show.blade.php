@extends('layouts.app')

@section('judul', 'Detail Laporan')

@section('konten')
    <div class="mb-3">
        <a href="{{ route('admin.laporan.index') }}" class="text-decoration-none small fw-semibold">&larr; Kembali ke Semua Laporan</a>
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
                            <div class="text-muted small">Pelapor</div>
                            <div class="fw-semibold">
                                {{ $laporan->user->name }}
                                <span class="badge rounded-pill text-bg-light border text-dark fw-normal ms-1">{{ $laporan->user->roleLabel() }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $laporan->user->email }}
                                @if ($laporan->user->nomor_induk)
                                    &middot; {{ $laporan->user->nomor_induk }}
                                @endif
                            </div>
                        </div>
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

        {{-- ================= FORM STATUS & TANGGAPAN ================= --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Perbarui Status Laporan</div>
                <div class="card-body">
                    <form action="{{ route('admin.laporan.update', $laporan) }}" method="POST" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach (config('laporan.status') as $nilai => $label)
                                    <option value="{{ $nilai }}" {{ old('status', $laporan->status) === $nilai ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggapan" class="form-label fw-semibold">
                                Tanggapan untuk Pelapor <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <textarea id="tanggapan"
                                      name="tanggapan"
                                      rows="6"
                                      class="form-control @error('tanggapan') is-invalid @enderror"
                                      placeholder="Contoh: Tim teknisi sudah dijadwalkan untuk pengecekan besok pagi.">{{ old('tanggapan', $laporan->tanggapan) }}</textarea>
                            @error('tanggapan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Tanggapan ini akan terlihat oleh pelapor.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body small text-muted">
                    <strong>Keterangan status:</strong>
                    <ul class="mb-0 mt-2 ps-3">
                        <li><strong>Menunggu</strong>: laporan baru masuk dan belum ditangani.</li>
                        <li><strong>Diproses</strong>: laporan sedang ditindaklanjuti.</li>
                        <li><strong>Selesai</strong>: kerusakan sudah diperbaiki.</li>
                        <li><strong>Ditolak</strong>: laporan tidak dapat ditindaklanjuti.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
