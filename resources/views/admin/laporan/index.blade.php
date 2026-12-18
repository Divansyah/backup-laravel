@extends('layouts.app')

@section('judul', 'Semua Laporan')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Semua Laporan</h1>
            <p class="text-muted mb-0">Pantau dan tindak lanjuti laporan kerusakan dari seluruh pengguna kampus.</p>
        </div>
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-primary">
            Pengguna Kampus ({{ $ringkasan['pengguna'] }})
        </a>
    </div>

    {{-- ================= KARTU RINGKASAN ================= --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <a href="{{ route('admin.laporan.index') }}" class="text-decoration-none text-reset">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-primary-subtle text-primary-emphasis">📋</div>
                        <div>
                            <div class="text-muted small">Total Laporan</div>
                            <div class="stat-number">{{ $ringkasan['total'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.laporan.index', ['status' => 'menunggu']) }}" class="text-decoration-none text-reset">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning-subtle text-warning-emphasis">⏳</div>
                        <div>
                            <div class="text-muted small">Menunggu</div>
                            <div class="stat-number">{{ $ringkasan['menunggu'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.laporan.index', ['status' => 'diproses']) }}" class="text-decoration-none text-reset">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-info-subtle text-info-emphasis">🔧</div>
                        <div>
                            <div class="text-muted small">Diproses</div>
                            <div class="stat-number">{{ $ringkasan['diproses'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.laporan.index', ['status' => 'selesai']) }}" class="text-decoration-none text-reset">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-success-subtle text-success-emphasis">✅</div>
                        <div>
                            <div class="text-muted small">Selesai</div>
                            <div class="stat-number">{{ $ringkasan['selesai'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.laporan.index', ['status' => 'ditolak']) }}" class="text-decoration-none text-reset">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-danger-subtle text-danger-emphasis">⛔</div>
                        <div>
                            <div class="text-muted small">Ditolak</div>
                            <div class="stat-number">{{ $ringkasan['ditolak'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="card mb-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach (config('laporan.status') as $nilai => $label)
                            <option value="{{ $nilai }}" {{ request('status') === $nilai ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="cari" class="form-label small fw-semibold">Cari</label>
                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ request('cari') }}"
                           class="form-control"
                           placeholder="Cari judul, lokasi, atau nama pelapor...">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Terapkan</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-light border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= TABEL LAPORAN ================= --}}
    <div class="card">
        <div class="card-body p-0">
            @if ($laporan->isEmpty())
                <div class="text-center p-5">
                    <div class="fs-1 mb-2">🔍</div>
                    <h2 class="h6 fw-bold">Tidak ada laporan yang cocok</h2>
                    <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau filter status.</p>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-primary btn-sm px-3">Tampilkan Semua</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Judul &amp; Lokasi</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporan as $item)
                                <tr>
                                    <td class="text-muted small">#{{ $item->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->judul }}</div>
                                        <div class="text-muted small">{{ $item->kategori }} &middot; {{ $item->lokasi }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $item->user->name }}</div>
                                        <div class="text-muted small">{{ $item->user->roleLabel() }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-{{ $item->statusWarna() }}">
                                            {{ $item->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-muted small text-nowrap">
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                            {{ $item->status === 'menunggu' ? 'Tindak Lanjuti' : 'Detail' }}
                                        </a>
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
