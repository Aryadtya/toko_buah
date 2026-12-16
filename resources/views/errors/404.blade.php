<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col items-center justify-center p-6 text-center font-sans">
    <span class="animate-melayang text-7xl" aria-hidden="true">🍌</span>
    <p class="mt-6 font-heading text-6xl font-bold text-primary-700">404</p>
    <h1 class="subjudul mt-2">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-ink-muted">Buah yang Anda cari mungkin sudah habis dipetik.</p>
    <a href="{{ url('/') }}" class="btn-utama mt-6">Ke beranda</a>
</body>
</html>
