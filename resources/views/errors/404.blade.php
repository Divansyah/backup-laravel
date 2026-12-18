<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>
    <div class="container py-5">
        <div class="card auth-wrapper text-center">
            <div class="card-body p-5">
                <div class="display-4 fw-bold text-primary mb-2">404</div>
                <h1 class="h4 fw-bold">Halaman Tidak Ditemukan</h1>
                <p class="text-muted mb-4">
                    Halaman yang kamu cari tidak tersedia atau sudah dipindahkan.
                </p>
                <a href="{{ url('/') }}" class="btn btn-primary px-4">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
