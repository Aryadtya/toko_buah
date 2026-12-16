<x-app-layout judul="Ajukan komplain">
    <div class="wadah !max-w-2xl">
        <a href="{{ route('pesanan.show', $pesanan->kode) }}" class="tautan">← Kembali ke pesanan</a>
        <h1 class="judul">Ajukan komplain</h1>
        <p class="text-sm text-ink-muted">Pesanan {{ $pesanan->kode }}</p>
        <form method="POST" action="{{ route('komplain.store', $pesanan->kode) }}" enctype="multipart/form-data" class="kartu mt-6 animate-naik space-y-4 p-5">
            @csrf
            <x-isian nama="jenis" label="Jenis komplain" tipe="select" required>
                @foreach (\App\Enums\JenisKomplain::cases() as $j)<option value="{{ $j->value }}" @selected(old('jenis') === $j->value)>{{ $j->label() }}</option>@endforeach
            </x-isian>
            <x-isian nama="deskripsi" label="Deskripsi" tipe="textarea" required minlength="10" maxlength="2000" placeholder="Jelaskan masalahnya (minimal 10 karakter)" />
            <x-isian nama="foto_bukti" label="Foto bukti (opsional, maks. 2 MB)" tipe="file" accept="image/jpeg,image/png,image/webp" />
            <button class="btn-utama w-full">Kirim komplain</button>
        </form>
    </div>
</x-app-layout>
