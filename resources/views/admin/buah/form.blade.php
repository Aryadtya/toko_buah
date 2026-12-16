<x-admin-layout :judul="($buah->exists ? 'Ubah' : 'Tambah').' buah'">
    <form method="POST" enctype="multipart/form-data" action="{{ $buah->exists ? route('admin.buah.update', $buah) : route('admin.buah.store') }}" class="kartu mx-auto grid max-w-2xl gap-4 p-5 sm:grid-cols-2">
        @csrf
        @if ($buah->exists) @method('PUT') @endif
        <x-isian nama="nama" label="Nama" :nilai="$buah->nama" required maxlength="150" />
        <x-isian nama="kategori_id" label="Kategori" tipe="select" required>
            @foreach ($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $buah->kategori_id) == $k->id)>{{ $k->nama }}</option>@endforeach
        </x-isian>
        <div class="sm:col-span-2"><x-isian nama="deskripsi" label="Deskripsi" tipe="textarea" :nilai="$buah->deskripsi" /></div>
        <x-isian nama="harga" label="Harga (Rupiah)" tipe="number" min="1" :nilai="$buah->harga" required />
        <x-isian nama="satuan" label="Satuan (kg, pack, buah)" :nilai="$buah->satuan" required maxlength="20" />
        <x-isian nama="stok" label="Stok" tipe="number" min="0" :nilai="$buah->stok" required />
        {{-- Stok awal, agar menyimpan formulir tidak menimpa pengurangan dari pesanan yang masuk sementara itu. --}}
        @if ($buah->exists)<input type="hidden" name="stok_awal" value="{{ old('stok_awal', $buah->stok) }}">@endif
        <x-isian nama="foto" label="Foto (jpg, png, webp, maks. 2 MB)" tipe="file" accept="image/jpeg,image/png,image/webp" />
        @if ($buah->fotoUrl())<img src="{{ $buah->fotoUrl() }}" alt="Foto {{ $buah->nama }} saat ini" class="h-32 w-32 rounded-xl object-cover">@endif
        <label class="flex min-h-[44px] items-center gap-3 sm:col-span-2"><input type="checkbox" name="tampil" value="1" @checked(old('_token') ? old('tampil') : $buah->tampil) class="h-5 w-5 rounded border-line text-primary-600 focus:ring-primary-600"> Tampilkan di web</label>
        <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row"><button class="btn-utama">Simpan</button><a href="{{ route('admin.buah.index') }}" class="btn-garis">Batal</a></div>
    </form>
</x-admin-layout>
