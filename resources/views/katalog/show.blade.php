<x-app-layout :judul="$buah->nama">
    @php($bisaBeli = $buah->stok > 0 && (! auth()->check() || ! auth()->user()->isAdmin()))
    <div class="wadah {{ $bisaBeli ? 'pb-60 md:pb-8' : '' }}" x-data="{ jumlah: 1, maks: {{ max($buah->stok, 1) }}, set(n) { this.jumlah = Math.min(this.maks, Math.max(1, parseInt(n) || 1)) } }">
        <a href="{{ route('katalog.index') }}" class="tautan">← Kembali ke katalog</a>

        <div class="mt-2 grid gap-6 md:grid-cols-2 md:gap-10">
            <div class="group animate-naik">
                <x-foto-buah :buah="$buah" rasio="aspect-[4/3]" :lazy="false" ukuran="text-[7rem] lg:text-[10rem]" class="rounded-3xl shadow-lg" />
            </div>

            <div class="animate-naik" style="animation-delay: 120ms">
                <span class="rounded-full bg-primary-100 px-3 py-1 text-sm font-semibold text-primary-700">{{ $buah->kategori->nama }}</span>
                <h1 class="judul mt-3">{{ $buah->nama }}</h1>
                <x-bintang class="mt-2 text-base" :nilai="$buah->ulasan_avg_rating ?? 0" :jumlah="$buah->ulasan_count" />
                <p class="mt-4 font-heading text-3xl font-semibold text-primary-700">{{ rupiah($buah->harga) }} <span class="font-sans text-base font-normal text-ink-muted">/ {{ $buah->satuan }}</span></p>
                <p class="mt-4 whitespace-pre-line text-ink-muted">{{ $buah->deskripsi ?: 'Buah segar pilihan untuk keluarga.' }}</p>
                <p class="mt-4 font-semibold {{ $buah->stok ? '' : 'text-berry-600' }}">{{ $buah->stok ? "Stok tersisa: {$buah->stok} {$buah->satuan}" : 'Stok habis' }}</p>

                @if ($bisaBeli)
                    <div class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white p-3 shadow-2xl md:static md:mt-6 md:border-0 md:bg-transparent md:p-0 md:shadow-none">
                        <p class="mb-2 flex justify-between md:hidden"><span class="text-ink-muted">{{ $buah->nama }}</span><span class="font-semibold text-primary-700">{{ rupiah($buah->harga) }} / {{ $buah->satuan }}</span></p>
                        @auth
                            <form method="POST" action="{{ route('keranjang.store') }}" class="flex max-w-md flex-col gap-2 lg:flex-row lg:items-start lg:gap-3">
                                @csrf
                                <input type="hidden" name="buah_id" value="{{ $buah->id }}">
                                <div class="flex shrink-0 items-center self-center rounded-xl border border-line bg-white lg:self-start">
                                    <button type="button" @click="set(jumlah - 1)" class="h-11 w-11 text-xl font-bold hover:bg-primary-50" aria-label="Kurangi jumlah">−</button>
                                    <label for="jumlah" class="sr-only">Jumlah</label>
                                    <input id="jumlah" type="number" name="jumlah" min="1" max="{{ $buah->stok }}" value="1" x-model="jumlah" @change="set(jumlah)" class="h-11 w-16 border-0 p-0 text-center text-base font-semibold focus:ring-primary-600">
                                    <button type="button" @click="set(jumlah + 1)" class="h-11 w-11 text-xl font-bold hover:bg-primary-50" aria-label="Tambah jumlah">+</button>
                                </div>
                                <div class="flex min-w-0 flex-1 flex-col gap-2">
                                    <button class="btn-garis w-full whitespace-nowrap !px-3"><x-ikon nama="keranjang" /> Tambah ke keranjang</button>
                                    <a :href="@js(route('checkout.create', ['beli' => $buah->id])) + '&jumlah=' + jumlah" href="{{ route('checkout.create', ['beli' => $buah->id]) }}" class="btn-utama w-full whitespace-nowrap !px-3">Beli sekarang <x-ikon nama="panah" /></a>
                                </div>
                            </form>
                            <p class="mt-2 hidden text-sm text-ink-muted md:block">Subtotal: <span class="font-semibold text-ink" x-text="'Rp ' + (jumlah * {{ $buah->harga }}).toLocaleString('id-ID')">{{ rupiah($buah->harga) }}</span></p>
                        @else
                            <a href="{{ route('login', ['kembali' => $buah->slug]) }}" class="btn-utama w-full md:w-auto"><x-ikon nama="keranjang" /> Tambah ke keranjang</a>
                            <p class="mt-1 text-center text-sm text-ink-muted md:text-left">Anda akan diminta masuk terlebih dahulu.</p>
                        @endauth
                        @error('jumlah')<p class="mt-1 text-sm font-semibold text-berry-600">{{ $message }}</p>@enderror
                    </div>
                @endif
            </div>
        </div>

        <section class="mt-12">
            <h2 class="subjudul">Ulasan pelanggan</h2>
            <div class="mt-4 grid gap-4 lg:grid-cols-2">
                @forelse ($ulasan as $item)
                    <article class="kartu p-4" data-muncul>
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-accent-100 font-bold text-accent-700">{{ Str::upper(Str::substr($item->detail->pesanan->user->name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold">{{ $item->detail->pesanan->user->name }}</p>
                                <p class="text-sm text-ink-muted">{{ tanggal($item->created_at) }}</p>
                            </div>
                            <x-bintang class="ml-auto" :nilai="$item->rating" />
                        </div>
                        @if ($item->komentar)<p class="mt-3 break-words">{{ $item->komentar }}</p>@endif
                    </article>
                @empty
                    <x-kosong judul="Belum ada ulasan" emoji="⭐">Jadilah yang pertama setelah membeli.</x-kosong>
                @endforelse
            </div>
            <div class="mt-6">{{ $ulasan->links() }}</div>
        </section>
    </div>
</x-app-layout>
