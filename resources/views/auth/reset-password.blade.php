<x-guest-layout>
    <h1 class="subjudul">Atur sandi baru</h1>
    <form method="POST" action="{{ route('password.store') }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-isian nama="email" label="Email" tipe="email" :nilai="$request->email" required autocomplete="username" />
        <x-isian nama="password" label="Sandi baru" tipe="password" required autofocus autocomplete="new-password" />
        <x-isian nama="password_confirmation" label="Ulangi sandi baru" tipe="password" required autocomplete="new-password" />
        <button class="btn-utama w-full">Simpan sandi</button>
    </form>
</x-guest-layout>
