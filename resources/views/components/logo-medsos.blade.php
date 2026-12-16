@props(['nama'])
{{-- Ikon medsos sederhana dengan warna yang lazim dikenali. --}}
@php($warna = ['instagram' => 'linear-gradient(45deg,#f09433,#dc2743 50%,#bc1888)', 'facebook' => '#1877F2', 'tiktok' => '#010101', 'whatsapp' => '#25D366'][$nama])
<span {{ $attributes->merge(['class' => 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white']) }} style="background: {{ $warna }}" aria-hidden="true">
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        @switch($nama)
            @case('instagram')<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>@break
            @case('facebook')<path fill="currentColor" stroke="none" d="M13.5 22v-8h2.7l.5-3.3h-3.2V8.6c0-1 .5-1.8 1.9-1.8h1.4V4c-.6-.1-1.5-.2-2.4-.2-2.5 0-4.1 1.5-4.1 4.2v2.7H7.5V14h2.8v8z"/>@break
            @case('tiktok')<path d="M14 4v11a4 4 0 11-4-4"/><path d="M14 4c.5 3 2.5 4.8 5 5"/>@break
            @case('whatsapp')<path d="M3.5 20.5l1.3-4A8.5 8.5 0 118 19.3z"/><path fill="currentColor" stroke="none" d="M9.2 7.8c.3-.1.7-.1.9.3l.8 1.9c.1.3-.4.9-.6 1.100.7 1.300 1.7 2.200 3 2.800.3-.3.700-.900.900-1 .300-.100 1.700.800 2 1 0 .500-.300 1.500-1.100 1.800-.900.400-2 .300-3.800-.600-2.200-1.200-3.800-3.600-3.900-4.5 0-1.2.9-2.400 1.800-2.800z"/>@break
        @endswitch
    </svg>
</span>
