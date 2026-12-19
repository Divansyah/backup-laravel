{{-- Lonceng notifikasi di navbar (untuk pengguna yang sudah login) --}}
@php
    $daftarNotifikasi = auth()->user()->notifikasi()->latest()->take(10)->get();
    $jumlahBelumDibaca = auth()->user()->notifikasi()->where('dibaca', false)->count();
@endphp

<li class="nav-item dropdown my-2 my-lg-0">
    <button class="btn btn-sm btn-outline-light position-relative" type="button"
            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Notifikasi">
        🔔
        @if ($jumlahBelumDibaca > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">
                {{ $jumlahBelumDibaca > 99 ? '99+' : $jumlahBelumDibaca }}
                <span class="visually-hidden">notifikasi belum dibaca</span>
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end notif-menu shadow">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <span class="fw-bold small">Notifikasi</span>
            @if ($jumlahBelumDibaca > 0)
                <form action="{{ route('notifikasi.bacaSemua') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        @forelse ($daftarNotifikasi as $notif)
            <form action="{{ route('notifikasi.buka', $notif) }}" method="POST" class="notif-item {{ $notif->dibaca ? '' : 'notif-belum-dibaca' }}">
                @csrf
                <button type="submit" class="btn btn-link fw-normal w-100 text-start text-decoration-none text-dark d-flex gap-2 align-items-start px-3 py-2 rounded-0">
                    <span class="{{ $notif->dibaca ? 'notif-dot-dibaca' : 'notif-dot' }}"></span>
                    <span class="small">
                        <span class="d-block">{{ $notif->pesan }}</span>
                        <span class="d-block text-muted notif-waktu">{{ $notif->created_at->diffForHumans() }}</span>
                    </span>
                </button>
            </form>
        @empty
            <div class="px-3 py-3 text-center text-muted small">Belum ada notifikasi.</div>
        @endforelse
    </div>
</li>
