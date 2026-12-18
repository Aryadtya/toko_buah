<x-admin-layout judul="Pelanggan">
    <form method="GET" class="flex max-w-xl gap-2">
        <label class="sr-only" for="q">Cari pelanggan</label>
        <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" class="isian flex-1">
        <button class="btn-utama">Cari</button>
    </form>
    <p class="mt-3 text-sm text-ink-muted">Akun yang sudah pernah memesan tidak bisa dihapus, supaya laporan penjualan tetap utuh.</p>
    <div class="kartu mt-4 overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Pesanan</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($pelanggan as $p)
                    <tr>
                        <td class="font-semibold">{{ $p->name }}</td>
                        <td class="break-all">{{ $p->email }}</td>
                        <td class="whitespace-nowrap">{{ tanggal($p->created_at) }}</td>
                        <td>{{ $p->pesanan_count }}</td>
                        <td>
                            <div class="flex justify-end">
                                @if ($p->pesanan_count === 0)
                                    <form method="POST" action="{{ route('admin.pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus akun {{ $p->email }}? Tidak bisa dibatalkan.')">@csrf @method('DELETE')<button class="btn-hapus !px-3" aria-label="Hapus {{ $p->email }}"><x-ikon nama="hapus" /></button></form>
                                @else
                                    <span class="text-sm text-ink-muted">Punya pesanan</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-ink-muted">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $pelanggan->links() }}</div>
</x-admin-layout>
