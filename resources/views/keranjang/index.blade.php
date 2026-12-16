<x-app-layout judul="Keranjang">
    <div class="wadah {{ $items->isNotEmpty() ? 'pb-40 md:pb-8' : '' }}">
        <h1 class="judul">Keranjang</h1>

        @if ($items->isEmpty())
            <x-kosong class="mt-6" judul="Keranjang masih kosong" emoji="🛒"><a href="{{ route('katalog.index') }}" class="btn-utama mt-3">Mulai belanja</a></x-kosong>
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-[1fr_18rem] lg:grid-cols-[1fr_22rem]">
                <div class="min-w-0 space-y-3">
                    @foreach ($items as $item)
                        @php($ada = $item->buah && $item->buah->tampil && $item->buah->stok > 0)
                        <article class="kartu flex animate-naik flex-wrap items-center gap-3 p-3 sm:gap-4 sm:p-4" style="animation-delay: {{ $loop->index * 60 }}ms">
                            <div class="group w-20 shrink-0"><x-foto-buah :buah="$item->buah" ukuran="text-4xl" class="rounded-xl" /></div>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-semibold">{{ $item->buah->nama ?? 'Buah tidak tersedia' }}</h2>
                                @if ($item->buah)
                                    <p class="text-sm text-ink-muted">{{ rupiah($item->buah->harga) }} / {{ $item->buah->satuan }} · stok {{ $item->buah->stok }}</p>
                                    <p class="font-semibold text-primary-700">{{ rupiah($item->buah->harga * $item->jumlah) }}</p>
                                @endif
                                @if (! $ada)
                                    <p class="text-sm font-semibold text-berry-600">Tidak tersedia, silakan hapus.</p>
                                @elseif ($item->jumlah > $item->buah->stok)
                                    <p class="text-sm font-semibold text-berry-600">Melebihi stok, kurangi jumlahnya.</p>
                                @endif
                            </div>
                            <div class="flex w-full items-center justify-end gap-2 sm:w-auto">
                                @if ($ada)
                                    <form method="POST" action="{{ route('keranjang.update', $item) }}" x-data="{ n: {{ $item->jumlah }}, ubah(d) { this.n = Math.min({{ $item->buah->stok }}, Math.max(1, this.n + d)); this.$nextTick(() => this.$root.requestSubmit()) } }">
                                        @csrf @method('PATCH')
                                        <div class="flex items-center rounded-xl border border-line">
                                            <button type="button" @click="ubah(-1)" class="h-11 w-11 text-xl font-bold hover:bg-primary-50" aria-label="Kurangi {{ $item->buah->nama }}">−</button>
                                            <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $item->buah->stok }}" x-model.number="n" onchange="this.form.requestSubmit()" class="h-11 w-16 border-0 p-0 text-center text-base font-semibold" aria-label="Jumlah {{ $item->buah->nama }}">
                                            <button type="button" @click="ubah(1)" class="h-11 w-11 text-xl font-bold hover:bg-primary-50" aria-label="Tambah {{ $item->buah->nama }}">+</button>
                                        </div>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('keranjang.destroy', $item) }}">@csrf @method('DELETE')
                                    <button class="flex h-11 w-11 items-center justify-center rounded-xl bg-berry-600 text-white transition hover:opacity-90 active:scale-95" aria-label="Hapus {{ $item->buah->nama ?? 'item' }}"><x-ikon nama="hapus" /></button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                    <form method="POST" action="{{ route('keranjang.kosongkan') }}" onsubmit="return confirm('Kosongkan seluruh keranjang?')">@csrf @method('DELETE')
                        <button class="tautan !text-berry-600">Kosongkan keranjang</button>
                    </form>
                </div>

                <aside>
                    <div class="kartu p-5 md:sticky md:top-24">
                        <h2 class="subjudul">Ringkasan</h2>
                        <p class="mt-3 flex justify-between"><span>Subtotal</span><span class="font-semibold">{{ rupiah($subtotal) }}</span></p>
                        <p class="mt-1 text-sm text-ink-muted">Ongkir dihitung saat checkout.</p>
                        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white p-3 shadow-2xl md:static md:mt-4 md:border-0 md:p-0 md:shadow-none">
                            <p class="mb-2 flex justify-between md:hidden"><span>Subtotal</span><span class="font-semibold">{{ rupiah($subtotal) }}</span></p>
                            @if ($bermasalah)
                                <p class="text-center text-sm font-semibold text-berry-600">Perbaiki item bertanda merah sebelum checkout.</p>
                            @else
                                <a href="{{ route('checkout.create') }}" class="btn-utama w-full">Checkout <x-ikon nama="panah" /></a>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
