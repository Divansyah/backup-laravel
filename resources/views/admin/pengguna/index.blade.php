@extends('layouts.app')

@section('judul', 'Pengguna Kampus')

@section('konten')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Pengguna Kampus</h1>
        <p class="text-muted mb-0">Daftar mahasiswa, staff, karyawan, dan admin yang terdaftar di SILAPOR.</p>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($pengguna->isEmpty())
                <div class="text-center p-5">
                    <div class="fs-1 mb-2">👥</div>
                    <h2 class="h6 fw-bold">Belum ada pengguna</h2>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Nomor Induk</th>
                                <th>Jumlah Laporan</th>
                                <th>Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengguna as $user)
                                <tr>
                                    <td class="fw-semibold">{{ $user->name }}</td>
                                    <td class="small">{{ $user->email }}</td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-{{ $user->roleWarna() }}">
                                            {{ $user->roleLabel() }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $user->nomor_induk ?? '-' }}</td>
                                    <td>
                                        @if ($user->isAdmin())
                                            <span class="text-muted small">-</span>
                                        @else
                                            <span class="fw-semibold">{{ $user->laporan_count }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small text-nowrap">
                                        {{ $user->created_at->translatedFormat('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($pengguna->hasPages())
            <div class="card-footer bg-white border-0 pt-0">
                {{ $pengguna->links() }}
            </div>
        @endif
    </div>
@endsection
