@props(['pesanan'])
@php($bayar = $pesanan->pembayaran->setRelation('pesanan', $pesanan))
<section class="animate-naik rounded-2xl bg-accent-100 p-4 sm:p-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="subjudul">Bayar dengan {{ $bayar->tujuan_nama }}</h2>
        @if (! $bayar->dilaporkan_pada)
            <p class="rounded-full bg-white px-4 py-1.5 font-bold tabular-nums text-accent-700 shadow-sm" x-data="hitungMundur({{ $pesanan->batas_bayar->getTimestamp() }}, {{ now()->getTimestamp() }})" role="timer">
                Sisa <span x-text="teks">{{ config('toko.batas_bayar_menit') }}:00</span>
            </p>
        @endif
    </div>

    <div class="mt-3 rounded-2xl bg-white p-4 text-center">
        @if ($bayar->channel === 'qris')
            <p class="inline-block rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-berry-600">DEMO: QR simulasi, tidak bisa dibayar</p>
            <canvas data-qr="{{ $bayar->isiQr() }}" class="mx-auto mt-3 !h-auto w-full max-w-[16rem] animate-naik" role="img" aria-label="Kode QR simulasi untuk pesanan {{ $pesanan->kode }}"></canvas>
            <p class="mt-2 text-sm text-ink-muted">Kode unik: <span class="font-mono font-semibold text-ink">{{ $bayar->kode_qr }}</span></p>
        @else
            <p class="text-sm text-ink-muted">Nomor tujuan</p>
            <div x-data="salin(@js($bayar->tujuan_nomor))">
                <p class="break-all font-mono text-2xl font-bold">{{ $bayar->tujuan_nomor }}</p>
                <button type="button" @click="salin" class="tautan" x-text="sudah ? 'Tersalin ✓' : 'Salin nomor'">Salin nomor</button>
            </div>
        @endif
        <p class="text-sm">a.n. <strong>{{ $bayar->tujuan_atas_nama }}</strong></p>
        <div class="mt-3 border-t border-line pt-3" x-data="salin(@js((string) $bayar->jumlah))">
            <p class="text-sm text-ink-muted">Bayar tepat sebesar</p>
            <p class="font-heading text-3xl font-bold text-primary-700">{{ rupiah($bayar->jumlah) }}</p>
            <button type="button" @click="salin" class="tautan" x-text="sudah ? 'Tersalin ✓' : 'Salin nominal'">Salin nominal</button>
        </div>
    </div>

    @if ($bayar->dilaporkan_pada)
        <p class="mt-3 rounded-xl bg-white p-3 font-semibold text-primary-700" role="status">Laporan pembayaran diterima. Menunggu dicek admin.</p>
    @else
        <form method="POST" action="{{ route('pesanan.lapor', $pesanan->kode) }}" class="mt-3">@csrf<button class="btn-aksen w-full animate-denyut"><x-ikon nama="centang" /> Saya sudah bayar</button></form>
        <p class="mt-2 text-sm">Bayar sebelum <strong>{{ tanggal($pesanan->batas_bayar) }}</strong>.</p>
    @endif
    @if (app()->environment('local'))<p class="mt-3 break-all text-sm text-ink-muted">Mode lokal: <code>php artisan toko:simulasi-bayar {{ $pesanan->kode }}</code></p>@endif
</section>
