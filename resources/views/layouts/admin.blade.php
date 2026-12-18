<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>{{ $judul }} · Admin {{ config('app.name') }}</title>
</head>
<body class="min-h-dvh font-sans antialiased">
    @php($menu = [
        ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'dasbor'],
        ['admin.buah.index', 'admin.buah.*', 'Buah', 'kotak'],
        ['admin.kategori.index', 'admin.kategori.*', 'Kategori', 'label'],
        ['admin.pesanan.index', 'admin.pesanan.*', 'Pesanan', 'nota'],
        ['admin.komplain.index', 'admin.komplain.*', 'Komplain', 'pesan'],
        ['admin.ulasan.index', 'admin.ulasan.*', 'Ulasan', 'bintang'],
        ['admin.pelanggan.index', 'admin.pelanggan.*', 'Pelanggan', 'pengguna'],
        ['admin.pengaturan.index', 'admin.pengaturan.*', 'Pengaturan', 'dompet'],
    ])
    <div x-data="{ geser: false, lipat: false }" @keydown.escape.window="geser = false" class="flex min-h-dvh">
        <div x-show="geser" x-cloak x-transition.opacity @click="geser = false" class="fixed inset-0 z-30 bg-ink/50 md:hidden"></div>

        <aside class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-primary-900 p-3 text-white transition-all duration-300 md:visible md:sticky md:top-0 md:h-dvh md:translate-x-0"
               :class="{ '!visible !translate-x-0': geser, 'md:!w-[4.5rem] lg:!w-64': lipat }">
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-[44px] items-center gap-2 px-2 font-heading text-xl font-bold">
                <span aria-hidden="true">🍊</span><span :class="lipat && 'md:hidden lg:inline'">Admin Toko</span>
            </a>
            <nav class="mt-4 flex flex-1 flex-col gap-1" aria-label="Menu admin">
                @foreach ($menu as [$route, $pola, $label, $ikon])
                    <a href="{{ route($route) }}" title="{{ $label }}" @if (request()->routeIs($pola)) aria-current="page" @endif
                       class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 font-semibold transition hover:translate-x-1 hover:bg-primary-800 {{ request()->routeIs($pola) ? 'bg-primary-700' : '' }}">
                        <x-ikon :nama="$ikon" /><span :class="lipat && 'md:sr-only lg:not-sr-only'">{{ $label }}</span>
                        @if ($route === 'admin.pesanan.index' && $perluDicek)<span class="ml-auto rounded-full bg-accent-700 px-2 text-xs" title="Pembayaran perlu dicek">{{ $perluDicek }}</span>@endif
                    </a>
                @endforeach
            </nav>
            <a href="{{ route('beranda') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 hover:bg-primary-800"><x-ikon nama="daun" /><span :class="lipat && 'md:sr-only lg:not-sr-only'">Lihat toko</span></a>
            <a href="{{ route('profile.edit') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 hover:bg-primary-800"><x-ikon nama="pengguna" /><span :class="lipat && 'md:sr-only lg:not-sr-only'">Profil</span></a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-3 hover:bg-primary-800"><x-ikon nama="panah" /><span :class="lipat && 'md:sr-only lg:not-sr-only'">Keluar</span></button></form>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-2 border-b border-line bg-white/90 px-3 backdrop-blur sm:px-6">
                <button type="button" @click="geser = true" class="flex h-11 w-11 items-center justify-center rounded-xl hover:bg-primary-50 md:hidden" aria-label="Buka menu"><x-ikon nama="menu" class="h-6 w-6" /></button>
                <button type="button" @click="lipat = ! lipat" class="hidden h-11 w-11 items-center justify-center rounded-xl hover:bg-primary-50 md:flex lg:hidden" aria-label="Lipat menu"><x-ikon nama="menu" class="h-6 w-6" /></button>
                <h1 class="truncate text-xl font-bold text-primary-900">{{ $judul }}</h1>
            </header>
            <x-pesan />
            <main class="animate-naik p-3 sm:p-6">
                @if ($errors->any())
                    <div class="mb-4 rounded-2xl bg-red-100 p-4 text-sm font-semibold text-berry-600" role="alert">{{ $errors->first() }}</div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
