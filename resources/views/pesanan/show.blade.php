<x-app-layout :judul="'Pesanan '.$pesanan->kode">
    @php
        $status = $pesanan->status->value;
        $bayar = $pesanan->pembayaran;
        $kirim = $pesanan->pengiriman;
        $bisaBayar = $status === 'menunggu_pembayaran' && $bayar->metode->value === 'online';
        $tahap = ['Dibuat', 'Diproses', 'Dikirim', 'Selesai'];
        $posisi = ['menunggu_pembayaran' => 0, 'diproses' => 1, 'dikirim' => 2, 'selesai' => 3, 'dikomplain' => 3][$status] ?? null;
        $komplainTerbuka = $pesanan->komplain->contains(fn ($k) => in_array($k->status->value, ['baru', 'diproses']));
    @endphp

    @if ($bisaBayar && config('services.midtrans.client_key'))
        @push('scripts')
            <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        @endpush
    @endif

    @if (session('pesanan_baru'))
        <div class="pointer-events-none fixed inset-0 z-50 overflow-hidden" aria-hidden="true">
            @for ($i = 0; $i < 24; $i++)
                <span class="absolute -top-10 animate-jatuh text-2xl" style="left: {{ ($i * 41) % 92 }}%; animation-delay: {{ ($i % 8) * 0.18 }}s">{{ ['🍊', '🍎', '🍇', '🍓', '🍌', '🥭'][$i % 6] }}</span>
            @endfor
        </div>
    @endif

    <div class="wadah !max-w-5xl">
        <a href="{{ route('pesanan.index') }}" class="tautan">← Semua pesanan</a>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0"><h1 class="judul break-all">{{ $pesanan->kode }}</h1><p class="text-sm text-ink-muted">Dibuat {{ tanggal($pesanan->created_at) }}</p></div>
            <x-badge :status="$pesanan->status" class="!text-base" />
        </div>

        @if ($posisi !== null)
            <ol class="kartu mt-6 grid grid-cols-4 p-4" aria-label="Tahapan pesanan">
                @foreach ($tahap as $i => $nama)
                    <li class="relative flex flex-col items-center text-center" @if ($i === $posisi) aria-current="step" @endif>
                        @if ($i > 0)<span class="absolute right-1/2 top-4 h-1 w-full {{ $i <= $posisi ? 'bg-primary-500' : 'bg-line' }}"></span>@endif
                        <span class="relative z-10 flex h-9 w-9 animate-naik items-center justify-center rounded-full font-bold {{ $i <= $posisi ? 'bg-primary-600 text-white' : 'border-2 border-line bg-white text-ink-muted' }} {{ $i === $posisi && $posisi < 3 ? 'ring-4 ring-primary-200' : '' }}" style="animation-delay: {{ $i * 150 }}ms">
                            @if ($i < $posisi || $posisi === 3)<x-ikon nama="centang" />@else {{ $i + 1 }} @endif
                        </span>
                        <span class="mt-2 text-xs font-semibold sm:text-sm">{{ $nama }}</span>
                    </li>
                @endforeach
            </ol>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="min-w-0 space-y-6">
                @if ($bisaBayar && $bayar->manual())
                    <x-bayar-manual :pesanan="$pesanan" />
                @elseif ($bisaBayar)
                    <section class="rounded-2xl bg-accent-100 p-5" x-data="bayarSnap(@js(route('pesanan.bayar', $pesanan->kode)))">
                        <h2 class="subjudul">Menunggu pembayaran</h2>
                        <p class="mt-1">Bayar sebelum <strong>{{ tanggal($pesanan->batas_bayar) }}</strong>.</p>
                        <button type="button" @click="bayar" :disabled="memuat" class="btn-aksen mt-3 animate-denyut"><x-ikon nama="dompet" /><span x-text="memuat ? 'Membuka pembayaran…' : 'Bayar sekarang'">Bayar sekarang</span></button>
                        <p x-show="galat" x-cloak x-text="galat" class="mt-2 text-sm font-semibold text-berry-600" role="alert"></p>
                        @if (app()->environment('local'))<p class="mt-3 break-all text-sm text-ink-muted">Mode lokal: <code>php artisan toko:simulasi-bayar {{ $pesanan->kode }}</code></p>@endif
                    </section>
                @endif

                <section class="kartu p-4 sm:p-5">
                    <h2 class="subjudul">Item</h2>
                    @foreach ($pesanan->detailPesanan as $d)
                        <div class="border-b border-line py-4 last:border-0">
                            <div class="flex items-center gap-3">
                                <div class="group w-16 shrink-0"><x-foto-buah :buah="$d->buah" ukuran="text-3xl" class="rounded-xl" /></div>
                                <div class="min-w-0 flex-1"><p class="font-semibold">{{ $d->nama_buah }}</p><p class="text-sm text-ink-muted">{{ $d->jumlah }} {{ $d->satuan }} × {{ rupiah($d->harga_satuan) }}</p></div>
                                <p class="whitespace-nowrap font-semibold">{{ rupiah($d->harga_satuan * $d->jumlah) }}</p>
                            </div>

                            @if ($d->ulasan)
                                <div class="mt-2 rounded-xl bg-primary-50 p-3 text-sm"><x-bintang :nilai="$d->ulasan->rating" /><p class="break-words">{{ $d->ulasan->komentar }}</p></div>
                            @elseif ($status === 'selesai')
                                <form method="POST" action="{{ route('ulasan.store', $d) }}" class="mt-3 rounded-xl bg-primary-50 p-3" x-data="{ nilai: 0, sorot: 0 }">
                                    @csrf
                                    <fieldset>
                                        <legend class="text-sm font-semibold">Beri bintang untuk {{ $d->nama_buah }}</legend>
                                        <div class="flex" @mouseleave="sorot = 0">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <label class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-lg text-3xl transition has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary-600" @mouseenter="sorot = {{ $i }}">
                                                    <input type="radio" name="rating" value="{{ $i }}" x-model.number="nilai" class="sr-only" required aria-label="{{ $i }} bintang">
                                                    <span class="inline-block transition-transform" :class="(sorot || nilai) >= {{ $i }} ? 'text-star scale-125' : 'text-ink-muted'" aria-hidden="true">★</span>
                                                </label>
                                            @endfor
                                        </div>
                                    </fieldset>
                                    <label for="komentar-{{ $d->id }}" class="sr-only">Komentar</label>
                                    <textarea id="komentar-{{ $d->id }}" name="komentar" rows="2" maxlength="1000" class="isian mt-2" placeholder="Ceritakan kesegarannya (opsional)"></textarea>
                                    <button class="btn-utama mt-2">Kirim ulasan</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                    <div class="mt-2 space-y-1 border-t border-line pt-3">
                        <p class="flex justify-between"><span>Subtotal</span><span>{{ rupiah($pesanan->subtotal) }}</span></p>
                        <p class="flex justify-between"><span>Ongkir {{ $kirim->layanan->label() }}</span><span>{{ rupiah($kirim->ongkir) }}</span></p>
                        <p class="flex justify-between font-heading text-2xl font-semibold text-primary-700"><span>Total</span><span>{{ rupiah($pesanan->total) }}</span></p>
                    </div>
                </section>

                @foreach ($pesanan->komplain as $k)
                    <section class="kartu p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2"><h2 class="subjudul">Komplain: {{ $k->jenis->label() }}</h2><x-badge :status="$k->status" /></div>
                        <p class="mt-2 whitespace-pre-line break-words">{{ $k->deskripsi }}</p>
                        @if ($k->foto_bukti)<img src="{{ \App\Support\Foto::url($k->foto_bukti) }}" alt="Foto bukti komplain" loading="lazy" class="mt-3 max-h-64 rounded-xl object-contain">@endif
                        @if ($k->tanggapan)<div class="mt-3 rounded-xl bg-primary-50 p-3"><p class="text-sm font-semibold">Tanggapan admin · {{ tanggal($k->ditanggapi_pada) }}</p><p class="whitespace-pre-line break-words">{{ $k->tanggapan }}</p></div>@endif
                    </section>
                @endforeach
            </div>

            <aside class="space-y-4">
                <section class="kartu p-4">
                    <h2 class="font-semibold">Pengiriman</h2>
                    <p class="mt-2 whitespace-pre-line break-words text-sm">{{ $pesanan->alamat_teks }}</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-2"><dt class="text-ink-muted">Layanan</dt><dd class="font-semibold">{{ $kirim->layanan->label() }}</dd></div>
                        <div class="flex items-center justify-between gap-2"><dt class="text-ink-muted">Status kirim</dt><dd><x-badge :status="$kirim->status_kirim" /></dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-ink-muted">No. referensi</dt><dd class="break-all font-semibold">{{ $kirim->no_referensi ?: '-' }}</dd></div>
                        @if ($kirim->catatan_kurir)<div><dt class="text-ink-muted">Catatan kurir</dt><dd class="break-words">{{ $kirim->catatan_kurir }}</dd></div>@endif
                    </dl>
                </section>
                <section class="kartu p-4">
                    <h2 class="font-semibold">Pembayaran</h2>
                    <dl class="mt-2 space-y-2 text-sm">
                        <div class="flex justify-between gap-2"><dt class="text-ink-muted">Metode</dt><dd class="text-right font-semibold">{{ $bayar->tujuan_nama ?? $bayar->metode->label() }}</dd></div>
                        <div class="flex items-center justify-between gap-2"><dt class="text-ink-muted">Status</dt><dd><x-badge :status="$bayar->status" /></dd></div>
                        @if ($pesanan->batas_bayar)<div class="flex justify-between gap-2"><dt class="text-ink-muted">Batas bayar</dt><dd class="text-right">{{ tanggal($pesanan->batas_bayar) }}</dd></div>@endif
                    </dl>
                </section>
                @if ($pesanan->catatan)<section class="kartu p-4"><h2 class="font-semibold">Catatan</h2><p class="mt-1 whitespace-pre-line break-words text-sm">{{ $pesanan->catatan }}</p></section>@endif

                @if ($status === 'dikirim')
                    <form method="POST" action="{{ route('pesanan.selesai', $pesanan->kode) }}" onsubmit="return confirm('Buah sudah Anda terima?')">@csrf<button class="btn-utama w-full"><x-ikon nama="centang" /> Pesanan diterima</button></form>
                @endif
                @if (in_array($status, ['dikirim', 'selesai']) && ! $komplainTerbuka)
                    <a href="{{ route('komplain.create', $pesanan->kode) }}" class="btn-garis w-full">Ajukan komplain</a>
                @endif
                @if ($status === 'menunggu_pembayaran' && ! $bayar->dilaporkan_pada)
                    <form method="POST" action="{{ route('pesanan.batal', $pesanan->kode) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="btn-hapus w-full">Batalkan pesanan</button></form>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
