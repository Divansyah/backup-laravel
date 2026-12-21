<?php

return [

    // Nama aplikasi yang diambil dari file .env
    'name' => env('APP_NAME', 'Laravel'),

    // Menentukan lingkungan aplikasi, seperti local atau production
    'env' => env('APP_ENV', 'production'),

    // Mengaktifkan atau menonaktifkan mode debug aplikasi
    'debug' => (bool) env('APP_DEBUG', false),

    // URL utama aplikasi
    'url' => env('APP_URL', 'http://localhost'),

    // Mengatur zona waktu aplikasi ke Makassar (WITA / UTC+8)
    'timezone' => 'Asia/Makassar',

    // Menentukan bahasa utama aplikasi
    'locale' => env('APP_LOCALE', 'en'),

    // Menentukan bahasa cadangan jika bahasa utama tidak tersedia
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    // Mengatur bahasa yang digunakan oleh Faker untuk menghasilkan data palsu
    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    // Menentukan algoritma enkripsi yang digunakan aplikasi
    'cipher' => 'AES-256-CBC',

    // Kunci enkripsi aplikasi yang diambil dari file .env
    'key' => env('APP_KEY'),

    // Daftar kunci enkripsi sebelumnya yang masih dapat digunakan
    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // Mengatur mekanisme yang digunakan untuk mode pemeliharaan aplikasi
    'maintenance' => [
        // Menentukan driver untuk mengaktifkan mode pemeliharaan
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),

        // Menentukan tempat penyimpanan data mode pemeliharaan
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];