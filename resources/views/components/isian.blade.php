@props(['nama', 'label', 'tipe' => 'text', 'nilai' => null, 'bag' => 'default'])
@php($galat = $errors->getBag($bag)->first($nama))
<div>
    <label for="{{ $nama }}" class="mb-1 block font-semibold">{{ $label }}</label>
    @if ($tipe === 'textarea')
        <textarea id="{{ $nama }}" name="{{ $nama }}" rows="4" {{ $attributes->merge(['class' => 'isian']) }}>{{ old($nama, $nilai) }}</textarea>
    @elseif ($tipe === 'select')
        <select id="{{ $nama }}" name="{{ $nama }}" {{ $attributes->merge(['class' => 'isian']) }}>{{ $slot }}</select>
    @else
        <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}" @if (! in_array($tipe, ['password', 'file'])) value="{{ old($nama, $nilai) }}" @endif {{ $attributes->merge(['class' => $tipe === 'file' ? 'block min-h-[44px] w-full text-base file:mr-3 file:min-h-[44px] file:rounded-xl file:border-0 file:bg-primary-100 file:px-4 file:font-semibold file:text-primary-700' : 'isian']) }}>
    @endif
    @if ($galat)<p class="mt-1 text-sm font-semibold text-berry-600" role="alert">{{ $galat }}</p>@endif
</div>
