<x-admin-layout judul="Ulasan">
    <div class="grid gap-3 lg:grid-cols-2">
        @forelse ($ulasan as $u)
            <article class="kartu-hidup flex flex-col p-4">
                <div class="flex flex-wrap justify-between gap-2">
                    <div><p class="font-bold">{{ $u->detail->nama_buah }}</p><p class="text-sm text-ink-muted">{{ $u->detail->pesanan->user->name }} · {{ tanggal($u->created_at) }}</p></div>
                    <x-bintang :nilai="$u->rating" />
                </div>
                <p class="mt-2 flex-1 break-words">{{ $u->komentar ?: '(tanpa komentar)' }}</p>
                <form method="POST" action="{{ route('admin.ulasan.update', $u) }}" class="mt-3 flex items-center justify-between gap-2">
                    @csrf @method('PATCH')<input type="hidden" name="tampil" value="{{ $u->tampil ? 0 : 1 }}">
                    <span class="text-sm font-semibold {{ $u->tampil ? 'text-primary-700' : 'text-berry-600' }}">{{ $u->tampil ? 'Ditampilkan' : 'Disembunyikan' }}</span>
                    <button class="btn-garis">{{ $u->tampil ? 'Sembunyikan' : 'Tampilkan' }}</button>
                </form>
            </article>
        @empty
            <x-kosong judul="Belum ada ulasan" emoji="⭐" />
        @endforelse
    </div>
    <div class="mt-4">{{ $ulasan->links() }}</div>
</x-admin-layout>
