@props(['judul', 'emoji' => '🧺'])
<div {{ $attributes->merge(['class' => 'kartu col-span-full flex animate-naik flex-col items-center px-6 py-12 text-center']) }}>
    <span class="animate-melayang text-6xl" aria-hidden="true">{{ $emoji }}</span>
    <p class="mt-4 font-heading text-xl font-semibold">{{ $judul }}</p>
    <div class="mt-2 text-ink-muted">{{ $slot }}</div>
</div>
