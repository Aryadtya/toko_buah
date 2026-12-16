@props(['status'])
@php
$warna = match ($status->value) {
    'lunas', 'selesai', 'terkirim' => 'bg-primary-100 text-primary-700',
    'menunggu_pembayaran', 'diproses', 'belum_dibayar', 'baru', 'belum_dipesan', 'kurir_dipesan' => 'bg-amber-100 text-amber-800',
    'dikirim', 'dalam_perjalanan' => 'bg-sky-100 text-sky-800',
    'dikomplain' => 'bg-accent-100 text-accent-700',
    default => 'bg-red-100 text-berry-600',
};
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 text-sm font-semibold $warna"]) }}>{{ $status->label() }}</span>
