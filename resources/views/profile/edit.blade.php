<x-dynamic-component :component="$user->isAdmin() ? 'admin-layout' : 'app-layout'" judul="Profil">
    <div class="mx-auto w-full max-w-2xl space-y-6 {{ $user->isAdmin() ? '' : 'px-4 py-8' }}">
        @unless ($user->isAdmin())<h1 class="judul">Profil</h1>@endunless
        <form method="POST" action="{{ route('profile.update') }}" class="kartu animate-naik space-y-4 p-5">
            @csrf @method('PATCH')
            <h2 class="subjudul">Data diri</h2>
            <x-isian nama="name" label="Nama" :nilai="$user->name" required autocomplete="name" />
            <x-isian nama="email" label="Email" tipe="email" :nilai="$user->email" required autocomplete="email" />
            <x-isian nama="no_hp" label="Nomor HP" tipe="tel" inputmode="numeric" :nilai="$user->no_hp" autocomplete="tel" />
            <button class="btn-utama w-full sm:w-auto">Simpan profil</button>
        </form>
        <form method="POST" action="{{ route('password.update') }}" class="kartu animate-naik space-y-4 p-5" style="animation-delay: 100ms">
            @csrf @method('PUT')
            <h2 class="subjudul">Ganti sandi</h2>
            @if (session('status') === 'password-updated')<p class="rounded-xl bg-primary-100 p-3 font-semibold text-primary-700" role="status">Sandi berhasil diganti.</p>@endif
            <x-isian nama="current_password" label="Sandi lama" tipe="password" bag="updatePassword" required autocomplete="current-password" />
            <x-isian nama="password" label="Sandi baru (minimal 8 karakter)" tipe="password" bag="updatePassword" required autocomplete="new-password" />
            <x-isian nama="password_confirmation" label="Ulangi sandi baru" tipe="password" bag="updatePassword" required autocomplete="new-password" />
            <button class="btn-utama w-full sm:w-auto">Ganti sandi</button>
        </form>
    </div>
</x-dynamic-component>
