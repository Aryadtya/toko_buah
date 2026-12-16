<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>{{ $judul ? "$judul · " : '' }}{{ config('app.name') }}</title>
    @stack('head')
</head>
<body class="flex min-h-dvh flex-col font-sans antialiased">
    @php($user = auth()->user())
    <header x-data="{ menu: false, cari: false, gulir: false }" @scroll.window="gulir = window.scrollY > 8" @keydown.escape.window="menu = false; cari = false"
            class="sticky top-0 z-40 border-b border-line bg-white/90 backdrop-blur transition-shadow" :class="gulir && 'shadow-lg'">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-0 px-3 sm:gap-2 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="group mr-auto flex min-h-[44px] items-center gap-2 md:mr-2">
                <span class="hidden text-2xl group-hover:animate-goyang min-[360px]:inline" aria-hidden="true">🍊</span>
                <span class="whitespace-nowrap font-heading text-lg font-bold text-primary-700 sm:text-xl">{{ config('app.name') }}</span>
            </a>

            <form action="{{ route('katalog.index') }}" class="relative mx-auto hidden w-full max-w-md md:block" role="search">
                <label for="cari-atas" class="sr-only">Cari buah</label>
                <x-ikon nama="cari" class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-ink-muted" />
                <input id="cari-atas" type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Cari buah segar…" class="isian rounded-full pl-10">
            </form>

            <button type="button" @click="cari = ! cari; menu = false" :aria-expanded="cari" class="flex h-11 w-11 items-center justify-center rounded-xl hover:bg-primary-50 md:hidden" aria-label="Cari">
                <x-ikon nama="cari" />
            </button>

            @if ($user && ! $user->isAdmin())
                <a href="{{ route('pesanan.index') }}" x-data="notifPesanan({{ $notifPesanan }}, @js(route('pesanan.notifikasi')))" class="relative flex h-11 w-11 items-center justify-center rounded-xl transition hover:bg-primary-50" :aria-label="'Pesanan, ' + jumlah + ' notifikasi'">
                    <x-ikon nama="nota" class="h-6 w-6" />
                    <span x-show="jumlah" x-cloak x-text="jumlah" class="absolute right-0 top-0 flex h-5 min-w-[1.25rem] animate-pantul items-center justify-center rounded-full bg-accent-700 px-1 text-xs font-bold text-white"></span>
                    <span x-show="baru" x-cloak x-transition class="fixed inset-x-4 bottom-4 z-50 rounded-2xl bg-primary-700 p-4 text-center text-sm font-semibold text-white shadow-xl sm:left-auto sm:w-80" role="status">🚚 Pesanan Anda sedang dikirim!</span>
                </a>
            @endif

            @if (! $user?->isAdmin())
                <a href="{{ route('keranjang.index') }}" class="relative flex h-11 w-11 items-center justify-center rounded-xl transition hover:bg-primary-50" aria-label="Keranjang, {{ $jumlahKeranjang }} item">
                    <x-ikon nama="keranjang" class="h-6 w-6" />
                    @if ($jumlahKeranjang)
                        <span class="absolute right-0 top-0 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-700 px-1 text-xs font-bold text-white {{ session('keranjang_bertambah') ? 'animate-pantul' : '' }}">{{ $jumlahKeranjang }}</span>
                    @endif
                </a>
            @endif

            <nav class="hidden items-center gap-1 md:flex" aria-label="Menu utama">
                @auth
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-utama">Panel admin</a>
                    @endif
                    <div class="relative" x-data="{ akun: false }" @click.outside="akun = false">
                        <button type="button" @click="akun = ! akun" :aria-expanded="akun" class="btn px-3 hover:bg-primary-50">
                            <x-ikon nama="pengguna" /><span class="hidden max-w-[8rem] truncate lg:inline">{{ $user->name }}</span><span class="sr-only">Menu akun</span>
                        </button>
                        <div x-show="akun" x-cloak x-transition class="kartu absolute right-0 mt-2 w-48 overflow-hidden py-1 shadow-xl">
                            <a href="{{ route('profile.edit') }}" class="flex min-h-[44px] items-center px-4 hover:bg-primary-50">Profil</a>
                            @unless ($user->isAdmin())<a href="{{ route('alamat.index') }}" class="flex min-h-[44px] items-center px-4 hover:bg-primary-50">Alamat saya</a>@endunless
                            <form method="POST" action="{{ route('logout') }}">@csrf<button class="flex min-h-[44px] w-full items-center px-4 text-berry-600 hover:bg-primary-50">Keluar</button></form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn px-3 hover:bg-primary-50">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-utama">Daftar</a>
                @endauth
            </nav>

            <button type="button" @click="menu = ! menu; cari = false" :aria-expanded="menu" class="flex h-11 w-11 items-center justify-center rounded-xl hover:bg-primary-50 md:hidden" aria-label="Buka menu">
                <x-ikon nama="menu" x-show="! menu" class="h-6 w-6" /><x-ikon nama="tutup" x-show="menu" x-cloak class="h-6 w-6" />
            </button>
        </div>

        <div x-show="cari" x-cloak x-transition class="border-t border-line bg-white p-3 md:hidden">
            <form action="{{ route('katalog.index') }}" class="flex gap-2" role="search">
                <label for="cari-hp" class="sr-only">Cari buah</label>
                <input id="cari-hp" type="search" name="q" placeholder="Cari buah segar…" class="isian">
                <button class="btn-utama px-4">Cari</button>
            </form>
        </div>

        <nav x-show="menu" x-cloak x-transition class="border-t border-line bg-white px-3 py-2 md:hidden" aria-label="Menu ponsel">
            @php($kelas = 'flex min-h-[44px] w-full items-center rounded-xl px-3 font-semibold hover:bg-primary-50')
            <a href="{{ route('katalog.index') }}" class="{{ $kelas }}">Katalog</a>
            @auth
                @if ($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ $kelas }}">Panel admin</a>
                @else
                    <a href="{{ route('pesanan.index') }}" class="{{ $kelas }}">Pesanan saya</a>
                    <a href="{{ route('alamat.index') }}" class="{{ $kelas }}">Alamat saya</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="{{ $kelas }}">Profil</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="{{ $kelas }} text-berry-600">Keluar</button></form>
            @else
                <a href="{{ route('login') }}" class="{{ $kelas }}">Masuk</a>
                <a href="{{ route('register') }}" class="{{ $kelas }}">Daftar</a>
            @endauth
        </nav>
    </header>

    <x-pesan />

    <main class="flex-1">{{ $slot }}</main>

    <x-kaki :toko="$toko" />
    @stack('scripts')
</body>
</html>
