@props(['toko'])
@php
    $medsos = [
        'instagram' => ['Instagram', 'https://instagram.com/', '📸', '@'],
        'facebook' => ['Facebook', 'https://facebook.com/', '👍', ''],
        'tiktok' => ['TikTok', 'https://www.tiktok.com/@', '🎵', '@'],
        'whatsapp' => ['WhatsApp', 'https://wa.me/', '💬', '+'],
    ];
    $peta = 'https://www.google.com/maps/search/?api=1&query='.urlencode($toko['alamat']);
@endphp
<footer class="relative mt-16 overflow-hidden bg-primary-900 text-white">
    <div class="flex justify-around py-3 text-3xl" aria-hidden="true">
        @foreach (['🍊', '🍎', '🍇', '🍓', '🥭', '🍍', '🍉'] as $i => $buah)
            <span class="animate-melayang {{ $i > 4 ? 'hidden sm:inline' : '' }}" style="animation-delay: -{{ $i }}s">{{ $buah }}</span>
        @endforeach
    </div>
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div data-muncul>
            <p class="font-heading text-2xl font-bold">{{ config('app.name') }}</p>
            <p class="mt-2 text-sm text-primary-200">Buah segar pilihan, diantar sampai depan pintu rumah Anda.</p>
            <p class="mt-3 text-sm text-primary-200">Antar: Maxim dan Grab<br>Bayar: QRIS, transfer, e-wallet, COD</p>
        </div>
        <div data-muncul style="--jeda: 80ms">
            <p class="font-semibold">Ikuti kami</p>
            <ul class="mt-3 space-y-2">
                @foreach ($medsos as $kunci => [$nama, $dasar, $emoji, $awalan])
                    <li>
                        @php($isi = $toko[$kunci])
                        <{{ $isi ? 'a' : 'span' }} @if ($isi) href="{{ $dasar.$isi }}" target="_blank" rel="noopener noreferrer" @endif class="group flex min-h-[44px] items-center gap-3 rounded-xl bg-primary-800 px-3 text-sm transition {{ $isi ? 'hover:translate-x-1 hover:bg-primary-700' : '' }}">
                            <span class="text-xl group-hover:animate-goyang" aria-hidden="true">{{ $emoji }}</span>
                            <span class="min-w-0 py-1"><span class="block font-semibold">{{ $nama }}</span><span class="block break-words text-primary-200">{{ $isi ? $awalan.$isi : 'segera hadir' }}</span></span>
                        </{{ $isi ? 'a' : 'span' }}>
                    </li>
                @endforeach
            </ul>
        </div>
        <div data-muncul style="--jeda: 160ms">
            <p class="font-semibold">Lokasi toko</p>
            <p class="mt-3 break-words text-sm text-primary-200">📍 {{ $toko['alamat'] }}</p>
            @if ($toko['jam_buka'])<p class="mt-2 text-sm text-primary-200">🕖 {{ $toko['jam_buka'] }}</p>@endif
            <a href="{{ $peta }}" target="_blank" rel="noopener noreferrer" class="btn mt-3 bg-white text-primary-900 hover:-translate-y-0.5">Buka di Google Maps</a>
        </div>
        <div data-muncul style="--jeda: 240ms">
            <p class="font-semibold">Jelajahi</p>
            <ul class="mt-3 text-sm">
                <li><a href="{{ route('katalog.index') }}" class="inline-flex min-h-[44px] items-center hover:underline">Katalog buah</a></li>
                @auth
                    <li><a href="{{ route('profile.edit') }}" class="inline-flex min-h-[44px] items-center hover:underline">Akun saya</a></li>
                @else
                    <li><a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center hover:underline">Daftar akun</a></li>
                @endauth
            </ul>
        </div>
    </div>
    <p class="border-t border-primary-800 px-4 py-4 text-center text-sm text-primary-200">© {{ date('Y') }} {{ config('app.name') }}</p>
</footer>
