<x-app-layout :judul="($alamat->exists ? 'Ubah' : 'Tambah').' alamat'">
    <div class="wadah !max-w-2xl">
        <a href="{{ route('alamat.index') }}" class="tautan">← Alamat saya</a>
        <h1 class="judul">{{ $alamat->exists ? 'Ubah' : 'Tambah' }} alamat</h1>
        <form method="POST" action="{{ $alamat->exists ? route('alamat.update', $alamat) : route('alamat.store') }}" class="kartu mt-6 grid animate-naik gap-4 p-5 sm:grid-cols-2">
            @csrf
            @if ($alamat->exists) @method('PUT') @endif
            <x-isian nama="penerima" label="Nama penerima" :nilai="$alamat->penerima" required maxlength="100" autocomplete="name" />
            <x-isian nama="no_hp" label="Nomor HP" tipe="tel" inputmode="numeric" :nilai="$alamat->no_hp" required maxlength="20" autocomplete="tel" />
            <div class="sm:col-span-2"><x-isian nama="alamat_lengkap" label="Alamat lengkap" tipe="textarea" :nilai="$alamat->alamat_lengkap" required autocomplete="street-address" /></div>
            <x-isian nama="kota" label="Kota" :nilai="$alamat->kota" required maxlength="100" autocomplete="address-level2" />
            <x-isian nama="kode_pos" label="Kode pos" tipe="tel" inputmode="numeric" :nilai="$alamat->kode_pos" maxlength="10" autocomplete="postal-code" />
            <label class="flex min-h-[44px] items-center gap-3 sm:col-span-2"><input type="checkbox" name="is_utama" value="1" @checked(old('is_utama', $alamat->is_utama)) class="h-5 w-5 rounded border-line text-primary-600 focus:ring-primary-600"> Jadikan alamat utama</label>
            <button class="btn-utama sm:col-span-2">Simpan alamat</button>
        </form>
    </div>
</x-app-layout>
