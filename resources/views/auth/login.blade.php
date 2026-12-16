<x-guest-layout>
    <h1 class="subjudul">Selamat datang kembali</h1>
    <p class="text-sm text-ink-muted">Masuk untuk melanjutkan belanja.</p>
    @if (session('status'))<p class="mt-3 rounded-xl bg-primary-100 p-3 text-sm font-semibold text-primary-700" role="status">{{ session('status') }}</p>@endif
    <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
        @csrf
        <x-isian nama="email" label="Email" tipe="email" required autofocus autocomplete="username" />
        <x-isian nama="password" label="Sandi" tipe="password" required autocomplete="current-password" />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="flex min-h-[44px] items-center gap-2 text-sm"><input type="checkbox" name="remember" class="h-5 w-5 rounded border-line text-primary-600 focus:ring-primary-600"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="tautan text-sm">Lupa sandi?</a>
        </div>
        <button class="btn-utama w-full">Masuk</button>
    </form>
    <p class="mt-4 text-center text-sm">Belum punya akun? <a href="{{ route('register') }}" class="tautan">Daftar</a></p>
</x-guest-layout>
