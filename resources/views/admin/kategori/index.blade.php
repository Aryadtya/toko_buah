<x-admin-layout judul="Kategori">
    <a href="{{ route('admin.kategori.create') }}" class="btn-utama">+ Tambah kategori</a>
    <div class="kartu mt-4 max-w-3xl overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Buah</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($kategori as $k)
                    <tr>
                        <td class="font-semibold">{{ $k->nama }}</td>
                        <td>{{ $k->buah_count }}</td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.kategori.edit', $k) }}" class="btn-garis !px-3">Ubah</a>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn-hapus !px-3" aria-label="Hapus {{ $k->nama }}"><x-ikon nama="hapus" /></button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-ink-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kategori->links() }}</div>
</x-admin-layout>
