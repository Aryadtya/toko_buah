<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ config('app.name', 'Toko Buah') }}</title>
</head>
<body class="min-h-dvh bg-cream text-ink">
    <header class="border-b border-line bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="font-heading text-2xl font-bold text-primary-900">Toko Buah</a>
            <div class="flex items-center gap-3 text-base">
                @auth
                    <a href="{{ url('/dashboard') }}" class="rounded-xl px-4 py-2.5 text-primary-700 hover:bg-primary-50">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-primary-700 hover:bg-primary-50">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-primary-600 px-5 py-2.5 font-semibold text-white hover:bg-primary-700">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-16 sm:px-6 lg:px-8">
        <p class="font-semibold uppercase tracking-wide text-primary-600">Segar setiap hari</p>
        <h1 class="max-w-3xl font-heading text-4xl font-bold text-primary-900 md:text-6xl">Buah segar, langsung ke rumah.</h1>
        <p class="max-w-2xl text-lg text-ink-muted">Temukan buah pilihan berkualitas untuk keluarga. Belanja mudah, pengiriman praktis.</p>
        @guest
            <a href="{{ route('register') }}" class="w-fit rounded-xl bg-primary-600 px-5 py-3 font-semibold text-white hover:bg-primary-700">Mulai belanja</a>
        @endguest
    </main>
</body>
</html>
