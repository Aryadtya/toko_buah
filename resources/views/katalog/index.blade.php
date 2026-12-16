<x-app-layout :judul="$q !== '' ? 'Cari: '.$q : null">
    @if (request()->routeIs('beranda') && ! request()->hasAny(['q', 'kategori', 'urut', 'page']))
        <section class="relative overflow-hidden bg-gradient-to-br from-primary-100 via-cream to-accent-100">
            <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 animate-gumpal rounded-full bg-primary-200 opacity-70 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 right-0 h-72 w-72 animate-gumpal rounded-full bg-accent-100 blur-3xl" style="animation-delay: -5s"></div>
            <div class="wadah relative grid items-center gap-8 py-10 md:grid-cols-2 md:py-16">
                <div class="animate-naik">
                    <p class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-primary-700 shadow-sm"><x-ikon nama="daun" class="h-4 w-4" /> Dipetik segar, dipilih teliti</p>
                    <h1 class="mt-4 font-heading text-4xl font-bold leading-tight text-primary-900 md:text-5xl lg:text-6xl">Buah segar dari pasar, <span class="text-accent-700">langsung ke rumah.</span></h1>
                    <p class="mt-4 max-w-lg text-lg text-ink-muted">Pilih buahnya, tentukan kurir Maxim atau Grab, lalu bayar online atau di tempat.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#katalog" class="btn-utama">Belanja sekarang <x-ikon nama="panah" /></a>
                        @guest<a href="{{ route('register') }}" class="btn-garis">Buat akun</a>@endguest
                    </div>
                </div>
                <div class="relative mx-auto h-56 w-full max-w-sm md:h-80" aria-hidden="true">
                    <div class="absolute inset-6 rounded-full bg-white/70 shadow-xl"></div>
                    <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-8xl drop-shadow-xl md:text-9xl">🧺</span>
                    <span class="absolute left-[6%] top-[8%] animate-melayang text-5xl drop-shadow-lg md:text-6xl">🍓</span>
                    <span class="absolute right-[8%] top-[4%] animate-melayang text-5xl drop-shadow-lg md:text-6xl" style="animation-delay: -1.5s">🍍</span>
                    <span class="absolute bottom-[8%] left-[2%] animate-melayang text-5xl drop-shadow-lg md:text-6xl" style="animation-delay: -3s">🥭</span>
                    <span class="absolute bottom-[4%] right-[10%] animate-melayang text-5xl drop-shadow-lg md:text-6xl" style="animation-delay: -4.5s">🍊</span>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-3 px-4 pt-6 sm:grid-cols-3 sm:px-6 lg:px-8">
            @foreach ([['daun', 'Stok selalu jujur', 'Sisa stok tampil di setiap buah.'], ['truk', 'Antar cepat', 'Pilih kurir Maxim atau Grab.'], ['dompet', 'Bayar fleksibel', 'QRIS, bank, e-wallet, atau COD.']] as [$ikon, $judulFitur, $isi])
                <div class="kartu-hidup group flex items-center gap-4 p-4" data-muncul style="--jeda: {{ $loop->index * 100 }}ms">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary-100 text-primary-700 group-hover:animate-goyang"><x-ikon :nama="$ikon" class="h-6 w-6" /></span>
                    <div><h2 class="font-semibold">{{ $judulFitur }}</h2><p class="text-sm text-ink-muted">{{ $isi }}</p></div>
                </div>
            @endforeach
        </section>
    @endif

    @if ($terpopuler->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div><h2 class="subjudul">🔥 Terpopuler</h2><p class="text-sm text-ink-muted">Paling banyak dibeli pelanggan.</p></div>
                <a href="{{ route('katalog.index', ['urut' => 'terpopuler']) }}" class="tautan">Lihat semua →</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($terpopuler as $item)
                    <x-kartu-buah :buah="$item" :urutan="$loop->index" :peringkat="$loop->iteration" />
                @endforeach
            </div>
        </section>
    @endif

    <div class="wadah scroll-mt-20" id="katalog" x-data="{ filter: false }">
        <div class="flex items-end justify-between gap-3">
            <div>
                <h2 class="subjudul">{{ $q !== '' ? "Hasil untuk \"$q\"" : ($kategoriAktif->nama ?? 'Katalog buah') }}</h2>
                <p class="text-sm text-ink-muted">{{ $buah->total() }} buah tersedia</p>
            </div>
            <button type="button" @click="filter = ! filter" :aria-expanded="filter" class="btn-garis md:hidden"><x-ikon nama="filter" /> Filter</button>
        </div>

        <div class="mt-4 grid gap-6 lg:grid-cols-[16rem_1fr]">
            <aside>
                <form action="{{ route('katalog.index') }}" class="kartu hidden gap-4 p-4 md:grid md:grid-cols-4 md:items-end lg:sticky lg:top-24 lg:grid-cols-1" :class="filter && '!grid'">
                    <x-isian nama="q" label="Cari nama" tipe="search" :nilai="$q" placeholder="mis. mangga" />
                    <x-isian nama="kategori" label="Kategori" tipe="select">
                        <option value="">Semua kategori</option>
                        @foreach ($semuaKategori as $k)<option value="{{ Str::slug($k->nama) }}" @selected($kategoriAktif?->id === $k->id)>{{ $k->nama }}</option>@endforeach
                    </x-isian>
                    <x-isian nama="urut" label="Urutkan" tipe="select">
                        @foreach (\App\Http\Controllers\KatalogController::URUT as $nilai => $label)<option value="{{ $nilai }}" @selected($urut === $nilai)>{{ $label }}</option>@endforeach
                    </x-isian>
                    <button class="btn-utama">Terapkan</button>
                </form>
            </aside>

            <div>
                <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 xl:grid-cols-4">
                    @forelse ($buah as $item)
                        <x-kartu-buah :buah="$item" :urutan="$loop->index" />
                    @empty
                        <x-kosong judul="Belum ada buah" emoji="🔍">Coba kata kunci atau kategori lain. <a href="{{ route('katalog.index') }}" class="tautan">Lihat semua</a></x-kosong>
                    @endforelse
                </div>
                <div class="mt-8">{{ $buah->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
