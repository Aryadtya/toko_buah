@props(['rekening', 'midtrans'])
{{-- Daftar metode pembayaran; semua baris memakai radio "bayar". --}}
@php
    $grup = [];
    foreach (\App\Models\MetodePembayaran::JENIS as $jenis => $judul) {
        foreach ($rekening->get($jenis, []) as $r) {
            $grup[$judul][] = ['rek-'.$r->id, $r->nama, $jenis === 'qris' ? 'Kode QR khusus pesanan Anda, langsung muncul' : ($jenis === 'transfer' ? 'Transfer ke rekening toko' : 'Kirim ke nomor e-wallet toko'), $jenis];
        }
    }
    if ($midtrans) {
        $grup['Gateway'][] = ['midtrans', 'Midtrans', 'QRIS, virtual account, atau e-wallet otomatis', 'gateway'];
    }
    $grup['Bayar di tempat'][] = ['cod', 'COD (Bayar di tempat)', 'Bayar saat buah diterima', 'cod'];
@endphp
<div class="mt-3 overflow-hidden rounded-2xl border border-line">
    @foreach ($grup as $judul => $baris)
        <p class="bg-primary-50 px-4 py-2 text-sm font-semibold text-primary-700">{{ $judul }}</p>
        @foreach ($baris as [$nilai, $nama, $ket, $ikon])
            <label class="group flex min-h-[64px] cursor-pointer items-center gap-3 border-t border-line bg-white px-4 py-3 transition hover:bg-primary-50 has-[:checked]:bg-accent-100">
                @if (in_array($ikon, ['cod', 'gateway']))
                    <span class="flex h-11 w-14 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-700"><x-ikon :nama="$ikon === 'cod' ? 'truk' : 'dompet'" class="h-6 w-6" /></span>
                @else
                    <x-logo-bayar :nama="$nama" :jenis="$ikon" class="transition group-hover:scale-110" />
                @endif
                <span class="min-w-0 flex-1"><span class="block font-semibold">{{ $nama }}</span><span class="block text-sm text-ink-muted">{{ $ket }}</span></span>
                <input type="radio" name="bayar" value="{{ $nilai }}" x-model="bayar" class="h-5 w-5 shrink-0 text-accent-500 focus:ring-accent-500">
            </label>
        @endforeach
    @endforeach
</div>
