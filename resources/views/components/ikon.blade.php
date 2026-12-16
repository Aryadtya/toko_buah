@props(['nama'])
@php
$jalur = [
    'cari' => 'M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z',
    'keranjang' => 'M3 3h2l2.4 12.2a1.5 1.5 0 001.5 1.3h8.5a1.5 1.5 0 001.5-1.2L20.5 8H6M10 21h.01M17 21h.01',
    'menu' => 'M4 6h16M4 12h16M4 18h16',
    'tutup' => 'M6 18L18 6M6 6l12 12',
    'pengguna' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0',
    'filter' => 'M3 5h18M6 12h12M10 19h4',
    'truk' => 'M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z',
    'qris' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2zM18 14h2M14 18v2',
    'bank' => 'M3 10l9-6 9 6M5 10v8m5-8v8m4-8v8m5-8v8M3 21h18',
    'dompet' => 'M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15V9H5a2 2 0 01-2-2zm13 8h.01',
    'daun' => 'M5 19C5 9 11 4 20 4c0 9-5 15-15 15zm0 0c2-5 5-8 9-10',
    'centang' => 'M5 13l4 4L19 7',
    'panah' => 'M5 12h14m-6-6l6 6-6 6',
    'dasbor' => 'M4 4h7v9H4zM13 4h7v5h-7zM13 11h7v9h-7zM4 15h7v5H4z',
    'kotak' => 'M4 7l8-4 8 4-8 4-8-4zm0 0v10l8 4 8-4V7M12 11v10',
    'label' => 'M3 12V4h8l10 10-8 8L3 12zm5-4h.01',
    'nota' => 'M6 3h12v18l-3-2-3 2-3-2-3 2V3zm3 5h6M9 12h6',
    'pesan' => 'M4 5h16v11H9l-5 4V5z',
    'bintang' => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z',
    'hapus' => 'M4 7h16M9 7V4h6v3m3 0l-1 13H7L6 7m4 4v6m4-6v6',
];
@endphp
<svg {{ $attributes->merge(['class' => 'h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $jalur[$nama] ?? '' }}"/></svg>
