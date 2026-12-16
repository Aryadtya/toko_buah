<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>{{ config('app.name') }}</title>
</head>
<body class="font-sans text-ink antialiased">
    <x-pesan />
    <div class="relative flex min-h-dvh flex-col items-center justify-center overflow-hidden px-4 py-8">
        <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 animate-gumpal rounded-full bg-primary-200 opacity-60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 animate-gumpal rounded-full bg-accent-100 blur-3xl" style="animation-delay: -6s"></div>
        <div class="pointer-events-none absolute inset-0 hidden sm:block" aria-hidden="true">
            <span class="absolute left-[12%] top-[20%] animate-melayang text-6xl">🍎</span>
            <span class="absolute right-[14%] top-[16%] animate-melayang text-5xl" style="animation-delay: -2s">🍌</span>
            <span class="absolute bottom-[18%] left-[18%] animate-melayang text-5xl" style="animation-delay: -4s">🍇</span>
            <span class="absolute bottom-[14%] right-[18%] animate-melayang text-6xl" style="animation-delay: -1s">🍉</span>
        </div>
        <a href="{{ route('beranda') }}" class="relative flex min-h-[44px] items-center gap-2 font-heading text-3xl font-bold text-primary-700">🍊 {{ config('app.name') }}</a>
        <div class="kartu relative mt-6 w-full max-w-md animate-naik p-6 shadow-xl sm:p-8">{{ $slot }}</div>
    </div>
</body>
</html>
