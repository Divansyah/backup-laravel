<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>
    <div class="container py-5">
        <div class="card auth-wrapper text-center">
            <div class="card-body p-5">
                <div class="display-4 fw-bold text-danger mb-2">403</div>
                <h1 class="h4 fw-bold">Akses Ditolak</h1>
                <p class="text-muted mb-4">
                    Maaf, kamu tidak memiliki izin untuk membuka halaman ini.
                    Halaman ini khusus untuk Admin Kampus.
                </p>
                <a href="{{ url('/') }}" class="btn btn-primary px-4">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
