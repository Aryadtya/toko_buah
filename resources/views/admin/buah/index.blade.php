<x-admin-layout judul="Buah">
    <form class="kartu grid gap-3 p-4 sm:grid-cols-2 sm:items-end xl:grid-cols-[1fr_14rem_auto_auto]">
        <x-isian nama="q" label="Cari nama" tipe="search" :nilai="request('q')" />
        <x-isian nama="kategori" label="Kategori" tipe="select">
            <option value="">Semua</option>
            @foreach ($kategori as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach
        </x-isian>
        <button class="btn-garis">Cari</button>
        <a href="{{ route('admin.buah.create') }}" class="btn-utama">+ Tambah buah</a>
    </form>

    @if ($buah->isEmpty())
        <x-kosong class="mt-4" judul="Belum ada buah" />
    @else
        <div class="mt-4 grid gap-3 lg:grid-cols-2 2xl:grid-cols-3">
            @foreach ($buah as $b)
                <article class="kartu-hidup group p-4">
                    <div class="flex gap-3">
                        <div class="w-20 shrink-0"><x-foto-buah :buah="$b" ukuran="text-4xl" class="rounded-xl" /></div>
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-bold">{{ $b->nama }}</h2>
                            <p class="text-sm text-ink-muted">{{ $b->kategori->nama }}</p>
                            <p class="font-semibold text-primary-700">{{ rupiah($b->harga) }} / {{ $b->satuan }}</p>
                            <span class="rounded-full px-2 py-0.5 text-sm font-semibold {{ $b->tampil ? 'bg-primary-100 text-primary-700' : 'bg-red-100 text-berry-600' }}">{{ $b->tampil ? 'Tampil' : 'Disembunyikan' }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.buah.stok', $b) }}" class="mt-3 flex flex-wrap items-center gap-2">
                        @csrf @method('PATCH')
                        <label for="stok-{{ $b->id }}" class="text-sm font-semibold">Stok</label>
                        <input id="stok-{{ $b->id }}" type="number" name="stok" min="0" value="{{ $b->stok }}" class="isian !w-24">
                        <button class="btn-garis">Simpan</button>
                        @if ($b->stok <= config('toko.stok_menipis'))<span class="rounded-full bg-accent-100 px-2 py-0.5 text-xs font-semibold text-accent-700">Menipis</span>@endif
                    </form>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.buah.tampil', $b) }}">@csrf @method('PATCH')<button class="btn-garis">{{ $b->tampil ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
                        <a href="{{ route('admin.buah.edit', $b) }}" class="btn-garis">Ubah</a>
                        <form method="POST" action="{{ route('admin.buah.destroy', $b) }}" class="ml-auto" onsubmit="return confirm('Hapus buah ini?')">@csrf @method('DELETE')<button class="btn-hapus" aria-label="Hapus {{ $b->nama }}"><x-ikon nama="hapus" /></button></form>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-4">{{ $buah->links() }}</div>
    @endif
</x-admin-layout>
