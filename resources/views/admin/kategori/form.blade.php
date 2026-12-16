<x-admin-layout :judul="($kategori->exists ? 'Ubah' : 'Tambah').' kategori'">
    <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" class="kartu mx-auto max-w-2xl space-y-4 p-5">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif
        <x-isian nama="nama" label="Nama kategori" :nilai="$kategori->nama" required maxlength="100" />
        <div class="flex flex-col gap-2 sm:flex-row"><button class="btn-utama">Simpan</button><a href="{{ route('admin.kategori.index') }}" class="btn-garis">Batal</a></div>
    </form>
</x-admin-layout>
