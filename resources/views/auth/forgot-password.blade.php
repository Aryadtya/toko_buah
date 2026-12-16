<x-guest-layout>
    <h1 class="subjudul">Lupa sandi</h1>
    <p class="text-sm text-ink-muted">Masukkan email Anda, kami kirim tautan untuk membuat sandi baru.</p>
    @if (session('status'))<p class="mt-3 rounded-xl bg-primary-100 p-3 text-sm font-semibold text-primary-700" role="status">{{ session('status') }}</p>@endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-4">
        @csrf
        <x-isian nama="email" label="Email" tipe="email" required autofocus autocomplete="email" />
        <button class="btn-utama w-full">Kirim tautan</button>
    </form>
    <p class="mt-4 text-center text-sm"><a href="{{ route('login') }}" class="tautan">Kembali masuk</a></p>
</x-guest-layout>
