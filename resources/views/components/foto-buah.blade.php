@props(['buah', 'rasio' => 'aspect-square', 'lazy' => true, 'ukuran' => 'text-7xl'])
<div {{ $attributes->merge(['class' => "relative w-full overflow-hidden bg-gradient-to-br from-primary-50 via-cream to-accent-100 $rasio"]) }}>
    @if ($buah?->fotoUrl())
        <img src="{{ $buah->fotoUrl() }}" alt="{{ $buah->nama }}" @if ($lazy) loading="lazy" @endif class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
    @else
        <div class="flex h-full w-full items-center justify-center" role="img" aria-label="{{ $buah->nama ?? 'Buah' }}">
            @if ($gambar = $buah?->ilustrasi())
                <x-gambar-buah :nama="$gambar" class="h-3/5 w-3/5 drop-shadow-lg transition duration-500 group-hover:-rotate-12 group-hover:scale-125" />
            @else
                <span class="{{ $ukuran }} select-none drop-shadow-lg transition duration-500 group-hover:-rotate-12 group-hover:scale-125" aria-hidden="true">{{ $buah?->emoji() ?? '🍏' }}</span>
            @endif
        </div>
    @endif
</div>
