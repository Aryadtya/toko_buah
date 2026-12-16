<x-admin-layout judul="Komplain">
    <nav class="flex flex-wrap gap-2" aria-label="Filter status">
        <a href="{{ route('admin.komplain.index') }}" class="{{ $status ? 'btn-garis' : 'btn-utama' }} !rounded-full !text-sm">Semua</a>
        @foreach (\App\Enums\StatusKomplain::cases() as $s)<a href="{{ route('admin.komplain.index', ['status' => $s->value]) }}" class="{{ $status === $s ? 'btn-utama' : 'btn-garis' }} !rounded-full !text-sm">{{ $s->label() }}</a>@endforeach
    </nav>
    <div class="mt-4 grid gap-3 lg:grid-cols-2">
        @forelse ($komplain as $k)
            <a href="{{ route('admin.komplain.show', $k) }}" class="kartu-hidup block p-4">
                <div class="flex flex-wrap justify-between gap-2"><span class="font-bold">{{ $k->jenis->label() }}</span><x-badge :status="$k->status" /></div>
                <p class="text-sm text-ink-muted">{{ $k->pesanan->kode }} · {{ $k->pesanan->user->name }} · {{ tanggal($k->created_at) }}</p>
                <p class="mt-2 break-words">{{ Str::limit($k->deskripsi, 120) }}</p>
            </a>
        @empty
            <x-kosong judul="Tidak ada komplain" emoji="🎉" />
        @endforelse
    </div>
    <div class="mt-4">{{ $komplain->links() }}</div>
</x-admin-layout>
