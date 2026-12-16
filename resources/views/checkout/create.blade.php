<x-app-layout judul="Checkout">
    @php($ongkir = config('toko.ongkir'))
    @php($pilihan = 'relative flex min-h-[44px] cursor-pointer gap-3 rounded-2xl border-2 border-line bg-white p-4 transition hover:border-primary-300 has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50 has-[:checked]:shadow-md')
    <div class="wadah pb-40 md:pb-8">
        <h1 class="judul">Checkout</h1>
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 grid gap-6 md:grid-cols-[1fr_20rem] lg:grid-cols-[1fr_24rem]"
              x-data="{ layanan: @js(old('layanan', 'maxim')), metode: @js(old('metode', 'cod')), ongkir: @js($ongkir), rp(n) { return 'Rp ' + n.toLocaleString('id-ID') } }">
            @csrf
            <div class="min-w-0 space-y-5">
                <section class="kartu animate-naik p-4 sm:p-5" role="radiogroup" aria-label="Alamat pengiriman">
                    <h2 class="subjudul">1. Alamat</h2>
                    <div class="mt-3 grid gap-3">
                        @foreach ($alamat as $a)
                            <label class="{{ $pilihan }}">
                                <input type="radio" name="alamat_id" value="{{ $a->id }}" @checked((int) old('alamat_id', $alamat->first()->id) === $a->id) class="mt-1 text-primary-600 focus:ring-primary-600">
                                <span class="min-w-0 break-words"><span class="font-semibold">{{ $a->penerima }} · {{ $a->no_hp }}</span><br><span class="text-sm text-ink-muted">{{ $a->alamat_lengkap }}, {{ $a->kota }} {{ $a->kode_pos }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    <a href="{{ route('alamat.create') }}" class="tautan mt-2">+ Tambah alamat baru</a>
                    @error('alamat_id')<p class="text-sm font-semibold text-berry-600">{{ $message }}</p>@enderror
                </section>

                <section class="kartu animate-naik p-4 sm:p-5" style="animation-delay: 80ms" role="radiogroup" aria-label="Layanan antar">
                    <h2 class="subjudul">2. Kurir</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach (\App\Enums\LayananKurir::cases() as $k)
                            <label class="{{ $pilihan }}">
                                <input type="radio" name="layanan" value="{{ $k->value }}" x-model="layanan" class="mt-1 text-primary-600 focus:ring-primary-600">
                                <span><span class="font-semibold">{{ $k->label() }}</span><br><span class="text-sm text-ink-muted">{{ rupiah($ongkir[$k->value]) }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('layanan')<p class="mt-1 text-sm font-semibold text-berry-600">{{ $message }}</p>@enderror
                </section>

                <section class="kartu animate-naik p-4 sm:p-5" style="animation-delay: 160ms" role="radiogroup" aria-label="Metode pembayaran">
                    <h2 class="subjudul">3. Pembayaran</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach (['cod' => ['Bayar di tempat (COD)', 'Bayar saat buah diterima.'], 'online' => ['Bayar online', 'QRIS, transfer bank, atau e-wallet.']] as $nilai => [$judulBayar, $ket])
                            <label class="{{ $pilihan }}">
                                <input type="radio" name="metode" value="{{ $nilai }}" x-model="metode" class="mt-1 text-primary-600 focus:ring-primary-600">
                                <span><span class="font-semibold">{{ $judulBayar }}</span><br><span class="text-sm text-ink-muted">{{ $ket }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    <p x-show="metode === 'online'" x-cloak x-transition class="mt-2 text-sm text-accent-700">Selesaikan pembayaran dalam {{ config('toko.batas_bayar_jam') }} jam, atau pesanan dibatalkan otomatis.</p>
                    @error('metode')<p class="mt-1 text-sm font-semibold text-berry-600">{{ $message }}</p>@enderror
                    <div class="mt-4"><x-isian nama="catatan" label="Catatan (opsional)" tipe="textarea" maxlength="1000" placeholder="mis. pilihkan yang belum terlalu matang" /></div>
                </section>
            </div>

            <aside>
                <div class="kartu p-5 lg:sticky lg:top-24">
                    <h2 class="subjudul">4. Ringkasan</h2>
                    <ul class="mt-2">
                        @foreach ($items as $item)
                            <li class="flex justify-between gap-3 border-b border-line py-3"><span>{{ $item->buah->nama }} × {{ $item->jumlah }}</span><span class="whitespace-nowrap">{{ rupiah($item->buah->harga * $item->jumlah) }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-3 flex justify-between"><span>Subtotal</span><span>{{ rupiah($subtotal) }}</span></p>
                    <p class="flex justify-between"><span>Ongkir</span><span x-text="rp(ongkir[layanan])">{{ rupiah($ongkir['maxim']) }}</span></p>
                    <p class="mt-2 flex justify-between border-t border-line pt-2 font-heading text-2xl font-semibold text-primary-700"><span>Total</span><span x-text="rp({{ $subtotal }} + ongkir[layanan])">{{ rupiah($subtotal + $ongkir['maxim']) }}</span></p>
                    <div class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white p-3 shadow-2xl md:static md:mt-4 md:border-0 md:p-0 md:shadow-none">
                        <p class="mb-2 flex justify-between font-semibold md:hidden"><span>Total</span><span x-text="rp({{ $subtotal }} + ongkir[layanan])">{{ rupiah($subtotal + $ongkir['maxim']) }}</span></p>
                        <button class="btn-utama w-full">Buat pesanan</button>
                    </div>
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
