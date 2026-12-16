{{-- Notifikasi melayang untuk pesan sukses dan galat. --}}
<div class="pointer-events-none fixed inset-x-0 top-20 z-50 flex flex-col items-center gap-2 px-4 sm:items-end sm:px-6" aria-live="polite">
    @foreach (['success' => ['bg-primary-700', 'centang'], 'error' => ['bg-berry-600', 'tutup']] as $kunci => [$latar, $ikon])
        @if (session($kunci) && is_string(session($kunci)))
            <div x-data="{ buka: true }" x-init="setTimeout(() => buka = false, 6000)" x-show="buka" x-transition.duration.300ms
                 class="pointer-events-auto flex w-full max-w-sm animate-naik items-center gap-3 rounded-2xl {{ $latar }} py-2 pl-4 pr-2 text-white shadow-xl" role="{{ $kunci === 'error' ? 'alert' : 'status' }}">
                <x-ikon :nama="$ikon" />
                <p class="flex-1 py-1 text-sm font-semibold">{{ session($kunci) }}</p>
                <button type="button" @click="buka = false" class="flex h-11 w-11 items-center justify-center" aria-label="Tutup pesan"><x-ikon nama="tutup" class="h-4 w-4" /></button>
            </div>
        @endif
    @endforeach
</div>
