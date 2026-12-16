@props(['nilai' => 0, 'jumlah' => null])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-sm']) }} role="img" aria-label="Bintang {{ number_format((float) $nilai, 1, ',', '.') }} dari 5">
    <span class="inline-flex" aria-hidden="true">@for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= round((float) $nilai) ? 'text-star' : 'text-line' }}">★</span>@endfor</span>
    @if ($jumlah !== null)<span class="text-ink-muted">{{ number_format((float) $nilai, 1, ',', '.') }} ({{ $jumlah }})</span>@endif
</span>
