@props(['nama'])
{{-- Ilustrasi sendiri untuk buah yang tidak punya emoji. --}}
<svg {{ $attributes }} viewBox="0 0 100 100" aria-hidden="true">
    @switch($nama)
        @case('durian')
            <path fill="#9BA832" stroke="#6E7A1F" stroke-width="2" stroke-linejoin="round" d="M50 12l7 7 10-3 3 10 10 2-2 10 9 6-6 9 6 9-9 6 2 10-10 2-3 10-10-3-7 8-7-8-10 3-3-10-10-2 2-10-9-6 6-9-6-9 9-6-2-10 10-2 3-10 10 3z"/>
            <path fill="none" stroke="#6E7A1F" stroke-width="2" stroke-linecap="round" d="M38 34l4 5 4-5m8 0l4 5 4-5M30 52l4 5 4-5m24 0l4 5 4-5M46 52l4 5 4-5M38 70l4 5 4-5m8 0l4 5 4-5"/>
            <path stroke="#6B4A2B" stroke-width="5" stroke-linecap="round" d="M50 14V5"/>
            @break
        @case('rambutan')
            <g stroke="#C73E07" stroke-width="3" stroke-linecap="round" fill="none">@for ($i = 0; $i < 24; $i++)<path transform="rotate({{ $i * 15 }} 50 54)" d="M50 26q-6-8 2-17"/>@endfor</g>
            <circle cx="50" cy="54" r="29" fill="#D6264A"/><circle cx="40" cy="44" r="7" fill="#fff" opacity=".3"/>
            @break
        @case('salak')
            <path fill="#8A4B22" stroke="#5C2F12" stroke-width="2" d="M50 8c20 18 31 37 31 55 0 19-14 29-31 29S19 82 19 63C19 45 30 26 50 8z"/>
            <path fill="none" stroke="#5C2F12" stroke-width="1.8" d="M38 30l6 7 6-7 6 7 6-7M28 46l7 8 7-8 8 8 8-8 7 8 7-8M24 62l8 8 8-8 10 8 10-8 8 8 8-8M31 77l8 8 11-8 11 8 8-8"/>
            @break
        @case('manggis')
            <circle cx="50" cy="58" r="31" fill="#5B1E55"/><circle cx="39" cy="50" r="8" fill="#fff" opacity=".25"/>
            <g fill="#5E8C31"><ellipse cx="36" cy="30" rx="15" ry="9" transform="rotate(25 36 30)"/><ellipse cx="64" cy="30" rx="15" ry="9" transform="rotate(-25 64 30)"/><ellipse cx="50" cy="28" rx="10" ry="13"/></g>
            <path stroke="#6B4A2B" stroke-width="5" stroke-linecap="round" d="M50 22V9"/>
            @break
        @case('naga')
            <ellipse cx="50" cy="54" rx="29" ry="36" fill="#E0337F"/>
            <g fill="#7DB343"><path d="M24 38L8 22l26 8zM76 38l16-16-26 8zM22 62L7 52l18-2zM78 62l15-10-18-2zM40 22L38 4l14 16zM60 22l8-15 2 20zM30 80l-14 6 9-18zM70 80l14 6-9-18z"/></g>
            <ellipse cx="42" cy="42" rx="6" ry="10" fill="#fff" opacity=".25"/>
            @break
        @case('belimbing')
            <path fill="#F5B50A" stroke="#C98E00" stroke-width="2.5" stroke-linejoin="round" d="M50 8l12 29 31 3-24 21 8 31-27-17-27 17 8-31L7 40l31-3z"/>
            <path fill="none" stroke="#C98E00" stroke-width="2" d="M50 52V8m0 44l43-12M50 52l26 40M50 52L23 92M50 52L7 40"/>
            @break
    @endswitch
</svg>
