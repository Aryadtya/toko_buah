@props(['nama', 'jenis'])
{{-- Lencana tulisan untuk mengenali metode bayar; bukan logo resmi penerbitnya. --}}
@php
    $kunci = strtolower(preg_replace('/[^a-z]/i', '', $nama));
    $lencana = [
        'qris' => ['QRIS', '#D6264A', '#fff'], 'bca' => ['BCA', '#0060AF', '#fff'], 'bri' => ['BRI', '#00529C', '#fff'],
        'bni' => ['BNI', '#E55300', '#fff'], 'mandiri' => ['mandiri', '#003D79', '#FFB700'], 'bsi' => ['BSI', '#00A39D', '#fff'],
        'seabank' => ['SeaBank', '#FF5A00', '#fff'], 'jago' => ['jago', '#FFB000', '#3D1F00'],
        'dana' => ['DANA', '#108EE9', '#fff'], 'ovo' => ['OVO', '#4C2A86', '#fff'], 'gopay' => ['gopay', '#00AED6', '#fff'],
        'shopeepay' => ['SPay', '#EE4D2D', '#fff'], 'linkaja' => ['LinkAja', '#E82529', '#fff'],
    ];
    $pilih = $lencana[$jenis === 'qris' ? 'qris' : str_replace('bank', $kunci === 'seabank' ? 'bank' : '', $kunci)] ?? null;
@endphp
@if ($pilih)
    <span {{ $attributes->merge(['class' => 'flex h-11 w-14 shrink-0 items-center justify-center overflow-hidden rounded-lg text-xs font-extrabold italic shadow-sm']) }} style="background: {{ $pilih[1] }}; color: {{ $pilih[2] }}" aria-hidden="true">{{ $pilih[0] }}</span>
@else
    <span {{ $attributes->merge(['class' => 'flex h-11 w-14 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-700']) }} aria-hidden="true"><x-ikon :nama="$jenis === 'transfer' ? 'bank' : 'dompet'" class="h-6 w-6" /></span>
@endif
