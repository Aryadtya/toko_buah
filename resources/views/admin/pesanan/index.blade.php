<x-admin-layout judul="Pesanan">
    <form class="kartu grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6 2xl:items-end">
        <x-isian nama="q" label="Kode / pelanggan" tipe="search" :nilai="$filter['q'] ?? null" />
        <x-isian nama="status" label="Status" tipe="select"><option value="">Semua</option>@foreach (\App\Enums\StatusPesanan::cases() as $s)<option value="{{ $s->value }}" @selected(($filter['status'] ?? '') === $s->value)>{{ $s->label() }}</option>@endforeach</x-isian>
        <x-isian nama="metode" label="Metode bayar" tipe="select"><option value="">Semua</option>@foreach (\App\Enums\MetodeBayar::cases() as $m)<option value="{{ $m->value }}" @selected(($filter['metode'] ?? '') === $m->value)>{{ $m->label() }}</option>@endforeach</x-isian>
        <x-isian nama="dari" label="Dari tanggal" tipe="date" :nilai="$filter['dari'] ?? null" />
        <x-isian nama="sampai" label="Sampai tanggal" tipe="date" :nilai="$filter['sampai'] ?? null" />
        <button class="btn-utama self-end">Terapkan</button>
    </form>

    @if ($pesanan->isEmpty())
        <x-kosong class="mt-4" judul="Tidak ada pesanan" emoji="📦" />
    @else
        <div class="mt-4 space-y-3 xl:hidden">
            @foreach ($pesanan as $p)
                <a href="{{ route('admin.pesanan.show', $p->kode) }}" class="kartu-hidup block p-4">
                    <div class="flex flex-wrap justify-between gap-2"><span class="font-bold">{{ $p->kode }}</span><x-badge :status="$p->status" /></div>
                    <p class="mt-1 text-sm">{{ $p->user->name }} · {{ tanggal($p->created_at) }}</p>
                    <div class="mt-2 flex items-center justify-between gap-2"><span class="font-semibold">{{ rupiah($p->total) }} <span class="text-sm uppercase text-ink-muted">{{ $p->pembayaran->metode->value }}</span></span><x-badge :status="$p->pembayaran->status" /></div>
                </a>
            @endforeach
        </div>
        <div class="kartu mt-4 hidden overflow-x-auto xl:block">
            <table class="tabel">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Bayar</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($pesanan as $p)
                        <tr>
                            <td class="whitespace-nowrap font-semibold">{{ $p->kode }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td class="whitespace-nowrap">{{ tanggal($p->created_at) }}</td>
                            <td class="whitespace-nowrap">{{ rupiah($p->total) }}</td>
                            <td class="uppercase">{{ $p->pembayaran->metode->value }}</td>
                            <td><x-badge :status="$p->pembayaran->status" /></td>
                            <td><x-badge :status="$p->status" /></td>
                            <td><a href="{{ route('admin.pesanan.show', $p->kode) }}" class="tautan">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pesanan->links() }}</div>
    @endif
</x-admin-layout>
