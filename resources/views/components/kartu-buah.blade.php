@props(['buah', 'urutan' => 0, 'peringkat' => null])
<a href="{{ route('katalog.show', $buah->slug) }}" data-muncul style="--jeda: {{ ($urutan % 4) * 80 }}ms" class="group block h-full">
    <article class="kartu-hidup flex h-full flex-col overflow-hidden">
        <div class="relative">
            <x-foto-buah :buah="$buah" ukuran="text-6xl sm:text-7xl" />
            @if ($peringkat)
                <span class="absolute right-2 top-2 rounded-full bg-accent-700 px-3 py-1 text-sm font-bold text-white shadow">🔥 #{{ $peringkat }}</span>
            @endif
            @if (! $buah->stok)
                <span class="absolute left-3 top-3 rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-berry-600">Stok habis</span>
            @elseif ($buah->stok <= config('toko.stok_menipis'))
                <span class="absolute left-3 top-3 rounded-full bg-accent-100 px-3 py-1 text-sm font-semibold text-accent-700">Stok menipis</span>
            @endif
        </div>
        <div class="flex flex-1 flex-col gap-1 p-3 sm:p-4">
            <h3 class="font-semibold leading-snug">{{ $buah->nama }}</h3>
            <p class="font-heading text-lg font-semibold text-primary-700">{{ rupiah($buah->harga) }}<span class="font-sans text-sm font-normal text-ink-muted"> / {{ $buah->satuan }}</span></p>
            <p class="text-sm text-ink-muted">{{ $buah->stok ? "Stok {$buah->stok} {$buah->satuan}" : 'Stok habis' }}</p>
            @if ($buah->terjual)<p class="text-sm font-semibold text-accent-700">{{ $buah->terjual }} terjual</p>@endif
            <x-bintang class="mt-auto flex-wrap" :nilai="$buah->ulasan_avg_rating ?? 0" :jumlah="$buah->ulasan_count ?? 0" />
        </div>
    </article>
</a>
