<x-admin-layout judul="Dashboard">
    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
        @foreach ([['Omzet hari ini', $omzetHariIni, true, 'dompet'], ['Omzet bulan ini', $omzetBulanIni, true, 'dasbor'], ['Komplain baru', $komplainBaru, false, 'pesan']] as [$label, $angka, $uang, $ikon])
            <div class="kartu-hidup p-4">
                <p class="flex items-center gap-2 text-sm text-ink-muted"><x-ikon :nama="$ikon" class="h-4 w-4" />{{ $label }}</p>
                <p class="mt-2 break-words text-xl font-bold text-primary-700 sm:text-2xl" data-hitung="{{ $angka }}" @if ($uang) data-rupiah @endif>{{ $uang ? rupiah($angka) : $angka }}</p>
            </div>
        @endforeach
        @foreach (\App\Enums\StatusPesanan::cases() as $s)
            <a href="{{ route('admin.pesanan.index', ['status' => $s->value]) }}" class="kartu-hidup block p-4">
                <x-badge :status="$s" class="!whitespace-normal" />
                <p class="mt-2 text-2xl font-bold" data-hitung="{{ $perStatus[$s->value] }}">{{ $perStatus[$s->value] }}</p>
            </a>
        @endforeach
    </div>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Periode">
        @foreach (\App\Services\LaporanService::PERIODE as $nilai => $label)
            <a href="{{ route('admin.dashboard', ['periode' => $nilai]) }}" class="{{ (string) $nilai === $periode ? 'btn-utama' : 'btn-garis' }} !rounded-full !text-sm">{{ $label }}</a>
        @endforeach
    </nav>

    <div class="mt-4 grid gap-4 xl:grid-cols-[2fr_1fr]">
        <section class="kartu min-w-0 p-4">
            <h2 class="font-bold">Penjualan harian</h2>
            <div class="mt-3 overflow-x-auto">
                <div class="relative h-72 min-w-[36rem] xl:min-w-0"><canvas id="grafik-penjualan" data-grafik="{{ json_encode($grafik) }}" role="img" aria-label="Grafik batang penjualan harian"></canvas></div>
            </div>
        </section>

        <div class="min-w-0 space-y-4">
            <section class="kartu overflow-x-auto p-4">
                <h2 class="font-bold">5 buah terlaris</h2>
                <table class="tabel mt-2">
                    <thead><tr><th>Buah</th><th class="text-right">Terjual</th></tr></thead>
                    <tbody>
                        @forelse ($terlaris as $t)
                            <tr><td>{{ $loop->iteration }}. {{ $t->nama_buah }}</td><td class="text-right font-semibold">{{ $t->terjual }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="text-ink-muted">Belum ada penjualan lunas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
            <section class="kartu p-4">
                <h2 class="font-bold">Stok menipis</h2>
                <ul class="mt-2">
                    @forelse ($menipis as $b)
                        <li class="flex items-center justify-between gap-2 border-t border-line py-1">
                            <a href="{{ route('admin.buah.edit', $b) }}" class="tautan">{{ $b->nama }}</a>
                            <span class="rounded-full bg-accent-100 px-3 py-1 text-sm font-semibold text-accent-700">{{ $b->stok }} {{ $b->satuan }}</span>
                        </li>
                    @empty
                        <li class="text-sm text-ink-muted">Semua stok aman.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-admin-layout>
