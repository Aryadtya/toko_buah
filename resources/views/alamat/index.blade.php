<x-app-layout judul="Alamat saya">
    <div class="wadah !max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="judul">Alamat saya</h1>
            <a href="{{ route('alamat.create') }}" class="btn-utama">+ Tambah alamat</a>
        </div>
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            @forelse ($alamat as $a)
                <article class="kartu-hidup flex animate-naik flex-col p-4">
                    <div class="flex items-start justify-between gap-2">
                        <p class="min-w-0 break-words font-semibold">{{ $a->penerima }} · {{ $a->no_hp }}</p>
                        @if ($a->is_utama)<span class="rounded-full bg-primary-100 px-3 py-1 text-sm font-semibold text-primary-700">Utama</span>@endif
                    </div>
                    <p class="mt-1 flex-1 break-words text-ink-muted">{{ $a->alamat_lengkap }}, {{ $a->kota }} {{ $a->kode_pos }}</p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <a href="{{ route('alamat.edit', $a) }}" class="btn-garis">Ubah</a>
                        @unless ($a->is_utama)<form method="POST" action="{{ route('alamat.utama', $a) }}">@csrf @method('PATCH')<button class="btn-garis">Jadikan utama</button></form>@endunless
                        <form method="POST" action="{{ route('alamat.destroy', $a) }}" onsubmit="return confirm('Hapus alamat ini?')" class="ml-auto">@csrf @method('DELETE')<button class="btn-hapus">Hapus</button></form>
                    </div>
                </article>
            @empty
                <x-kosong judul="Belum ada alamat" emoji="🏠">Tambahkan alamat agar bisa checkout.</x-kosong>
            @endforelse
        </div>
        <div class="mt-6">{{ $alamat->links() }}</div>
    </div>
</x-app-layout>
