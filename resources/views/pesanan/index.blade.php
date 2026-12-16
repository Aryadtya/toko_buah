<x-app-layout judul="Pesanan saya">
    <div class="wadah">
        <h1 class="judul">Pesanan saya</h1>
        <nav class="mt-4 flex flex-wrap gap-2" aria-label="Filter status">
            <a href="{{ route('pesanan.index') }}" class="{{ $status ? 'btn-garis' : 'btn-utama' }} !rounded-full !text-sm">Semua</a>
            @foreach (\App\Enums\StatusPesanan::cases() as $s)
                <a href="{{ route('pesanan.index', ['status' => $s->value]) }}" class="{{ $status === $s ? 'btn-utama' : 'btn-garis' }} !rounded-full !text-sm">{{ $s->label() }}</a>
            @endforeach
        </nav>

        @if ($pesanan->isEmpty())
            <x-kosong class="mt-6" judul="Belum ada pesanan" emoji="📦"><a href="{{ route('katalog.index') }}" class="btn-utama mt-3">Mulai belanja</a></x-kosong>
        @else
            <div class="mt-6 space-y-3 lg:hidden">
                @foreach ($pesanan as $p)
                    <a href="{{ route('pesanan.show', $p->kode) }}" class="kartu-hidup block p-4" data-muncul>
                        <div class="flex flex-wrap items-center justify-between gap-2"><span class="font-semibold">{{ $p->kode }} @if ($p->notif_kirim)<span class="ml-1 animate-pulse rounded-full bg-accent-700 px-2 py-0.5 text-xs text-white">Baru dikirim</span>@endif</span><x-badge :status="$p->status" /></div>
                        <p class="mt-1 truncate text-sm text-ink-muted">{{ $p->detailPesanan->pluck('nama_buah')->join(', ') }}</p>
                        <p class="mt-2 flex justify-between"><span class="text-sm text-ink-muted">{{ tanggal($p->created_at) }}</span><span class="font-semibold text-primary-700">{{ rupiah($p->total) }}</span></p>
                    </a>
                @endforeach
            </div>
            <div class="kartu mt-6 hidden overflow-x-auto lg:block">
                <table class="tabel">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Buah</th><th>Total</th><th>Pembayaran</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                    <tbody>
                        @foreach ($pesanan as $p)
                            <tr>
                                <td class="whitespace-nowrap font-semibold">{{ $p->kode }} @if ($p->notif_kirim)<span class="ml-1 animate-pulse rounded-full bg-accent-700 px-2 py-0.5 text-xs text-white">Baru</span>@endif</td>
                                <td class="whitespace-nowrap">{{ tanggal($p->created_at) }}</td>
                                <td class="max-w-[14rem] truncate">{{ $p->detailPesanan->pluck('nama_buah')->join(', ') }}</td>
                                <td class="whitespace-nowrap font-semibold">{{ rupiah($p->total) }}</td>
                                <td><x-badge :status="$p->pembayaran->status" /></td>
                                <td><x-badge :status="$p->status" /></td>
                                <td><a href="{{ route('pesanan.show', $p->kode) }}" class="tautan">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $pesanan->links() }}</div>
        @endif
    </div>
</x-app-layout>
