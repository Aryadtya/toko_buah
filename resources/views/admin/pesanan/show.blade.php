<x-admin-layout :judul="'Pesanan '.$pesanan->kode">
    @php
        $status = $pesanan->status->value;
        $bayar = $pesanan->pembayaran;
        $kirim = $pesanan->pengiriman;
        $pilihanKirim = \App\Http\Controllers\Admin\PesananController::statusKirimTersedia($pesanan->status);
        $bisaLunas = $bayar->metode->value === 'cod' && $bayar->status->value === 'belum_dibayar' && in_array($status, ['dikirim', 'selesai']);
        $url = route('admin.pesanan.update', $pesanan->kode);
    @endphp
    <a href="{{ route('admin.pesanan.index') }}" class="tautan">← Semua pesanan</a>
    <div class="grid gap-4 xl:grid-cols-[2fr_1fr]">
        <div class="min-w-0 space-y-4">
            <section class="kartu p-4">
                <div class="flex flex-wrap items-center gap-2"><x-badge :status="$pesanan->status" /><x-badge :status="$bayar->status" /><span class="text-sm text-ink-muted">{{ tanggal($pesanan->created_at) }}</span></div>
                <div class="mt-3 overflow-x-auto">
                    <table class="tabel">
                        <thead><tr><th>Buah</th><th>Jumlah</th><th>Harga</th><th class="text-right">Subtotal</th></tr></thead>
                        <tbody>
                            @foreach ($pesanan->detailPesanan as $d)
                                <tr><td class="font-semibold">{{ $d->nama_buah }}</td><td class="whitespace-nowrap">{{ $d->jumlah }} {{ $d->satuan }}</td><td class="whitespace-nowrap">{{ rupiah($d->harga_satuan) }}</td><td class="whitespace-nowrap text-right">{{ rupiah($d->jumlah * $d->harga_satuan) }}</td></tr>
                            @endforeach
                            <tr><td colspan="3">Ongkir {{ $kirim->layanan->label() }}</td><td class="whitespace-nowrap text-right">{{ rupiah($kirim->ongkir) }}</td></tr>
                            <tr><td colspan="3" class="font-bold">Total</td><td class="whitespace-nowrap text-right font-bold text-primary-700">{{ rupiah($pesanan->total) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="kartu grid gap-4 p-4 sm:grid-cols-2">
                <div class="min-w-0">
                    <h2 class="font-bold">Pelanggan</h2>
                    <p>{{ $pesanan->user->name }}</p><p class="break-all text-sm text-ink-muted">{{ $pesanan->user->email }} {{ $pesanan->user->no_hp }}</p>
                    <p class="mt-2 whitespace-pre-line break-words">{{ $pesanan->alamat_teks }}</p>
                </div>
                <div class="min-w-0">
                    <h2 class="font-bold">Pembayaran</h2>
                    <p>{{ $bayar->metode->label() }}</p>
                    @if ($bayar->manual())<p class="break-words text-sm font-semibold">{{ $bayar->tujuan_nama }} · {{ $bayar->tujuan_nomor }} a.n. {{ $bayar->tujuan_atas_nama }}</p>@endif
                    <p class="text-sm text-ink-muted">Kanal: {{ $bayar->channel ?: '-' }}<br>Referensi: <span class="break-all">{{ $bayar->referensi_gateway ?: '-' }}</span><br>Dibayar: {{ tanggal($bayar->dibayar_pada) }}</p>
                    @if ($pesanan->catatan)<h2 class="mt-3 font-bold">Catatan</h2><p class="whitespace-pre-line break-words">{{ $pesanan->catatan }}</p>@endif
                </div>
            </section>
            @foreach ($pesanan->komplain as $k)
                <a href="{{ route('admin.komplain.show', $k) }}" class="kartu-hidup flex flex-wrap items-center justify-between gap-2 p-4"><span class="font-semibold">Komplain: {{ $k->jenis->label() }}</span><x-badge :status="$k->status" /></a>
            @endforeach
        </div>

        <aside class="space-y-4">
            <section class="kartu space-y-3 p-4">
                <h2 class="font-bold">Tindakan</h2>
                @if ($status === 'diproses')
                    <form method="POST" action="{{ $url }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="kirim"><button class="btn-utama w-full"><x-ikon nama="truk" /> Kirim pesanan</button></form>
                @endif
                @if ($status === 'menunggu_pembayaran' && $bayar->manual())
                    <p class="text-sm {{ $bayar->dilaporkan_pada ? 'font-semibold text-accent-700' : 'text-ink-muted' }}">{{ $bayar->dilaporkan_pada ? 'Pelanggan menyatakan sudah membayar '.tanggal($bayar->dilaporkan_pada).'. Cek mutasi rekening.' : 'Pelanggan belum menyatakan sudah membayar.' }}</p>
                    <form method="POST" action="{{ $url }}" onsubmit="return confirm('Uang sudah masuk ke rekening?')">@csrf @method('PATCH')<input type="hidden" name="aksi" value="konfirmasi"><button class="btn-utama w-full"><x-ikon nama="centang" /> Konfirmasi pembayaran</button></form>
                    <form method="POST" action="{{ $url }}" onsubmit="return confirm('Tolak pesanan ini? Stok akan dikembalikan.')">@csrf @method('PATCH')<input type="hidden" name="aksi" value="tolak"><button class="btn-hapus w-full">Tolak pesanan</button></form>
                @endif
                @if ($bisaLunas)
                    <form method="POST" action="{{ $url }}" onsubmit="return confirm('Uang sudah diterima?')">@csrf @method('PATCH')<input type="hidden" name="aksi" value="lunas"><button class="btn-utama w-full"><x-ikon nama="dompet" /> Tandai lunas</button></form>
                @endif
                @if ($status === 'diproses')
                    <form method="POST" action="{{ $url }}" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">@csrf @method('PATCH')<input type="hidden" name="aksi" value="batal"><button class="btn-hapus w-full">Batalkan pesanan</button></form>
                @endif
                @if (! $bisaLunas && $status !== 'diproses' && ! ($status === 'menunggu_pembayaran' && $bayar->manual()))
                    <p class="text-sm text-ink-muted">Tidak ada tindakan untuk status ini.</p>
                @endif
            </section>

            <section class="kartu p-4">
                <div class="flex flex-wrap items-center justify-between gap-2"><h2 class="font-bold">Kurir {{ $kirim->layanan->label() }}</h2><x-badge :status="$kirim->status_kirim" /></div>
                <p class="mt-1 text-sm text-ink-muted">Dikirim: {{ tanggal($kirim->dikirim_pada) }}<br>Diterima: {{ tanggal($kirim->diterima_pada) }}</p>
                @if ($pilihanKirim)
                    <form method="POST" action="{{ $url }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')<input type="hidden" name="aksi" value="kurir">
                        <x-isian nama="status_kirim" label="Status pengiriman" tipe="select">@foreach ($pilihanKirim as $s)<option value="{{ $s->value }}" @selected($kirim->status_kirim === $s)>{{ $s->label() }}</option>@endforeach</x-isian>
                        <x-isian nama="no_referensi" label="No. referensi kurir" :nilai="$kirim->no_referensi" maxlength="100" />
                        <x-isian nama="catatan_kurir" label="Catatan kurir" tipe="textarea" :nilai="$kirim->catatan_kurir" />
                        <button class="btn-garis w-full">Simpan data kurir</button>
                    </form>
                @else
                    <p class="mt-2 break-all text-sm">Referensi: {{ $kirim->no_referensi ?: '-' }}</p>
                @endif
            </section>
        </aside>
    </div>
</x-admin-layout>
