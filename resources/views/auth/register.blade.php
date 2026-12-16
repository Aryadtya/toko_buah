<x-guest-layout>
    <h1 class="subjudul">Buat akun</h1>
    <p class="text-sm text-ink-muted">Gratis, cukup satu menit.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
        @csrf
        <x-isian nama="name" label="Nama" required autofocus autocomplete="name" />
        <x-isian nama="email" label="Email" tipe="email" required autocomplete="username" />
        <x-isian nama="no_hp" label="Nomor HP (opsional)" tipe="tel" inputmode="numeric" autocomplete="tel" />
        <x-isian nama="password" label="Sandi (minimal 8 karakter)" tipe="password" required autocomplete="new-password" />
        <x-isian nama="password_confirmation" label="Ulangi sandi" tipe="password" required autocomplete="new-password" />
        <button class="btn-utama w-full">Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="tautan">Masuk</a></p>
</x-guest-layout>
