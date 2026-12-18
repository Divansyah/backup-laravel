@extends('layouts.app')

@section('judul', 'Edit Laporan')

@section('konten')
    <div class="mb-3">
        <a href="{{ route('laporan.show', $laporan) }}" class="text-decoration-none small fw-semibold">&larr; Kembali ke Detail Laporan</a>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>Edit Laporan #{{ $laporan->id }}</span>
                    <span class="badge rounded-pill text-bg-{{ $laporan->statusWarna() }}">{{ $laporan->statusLabel() }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info small">
                        Laporan hanya bisa diubah selama statusnya masih <strong>Menunggu</strong>.
                    </div>

                    @include('laporan._form')
                </div>
            </div>
        </div>
    </div>
@endsection
