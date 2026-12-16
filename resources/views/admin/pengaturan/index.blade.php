<x-admin-layout judul="Pengaturan">
    <div class="grid gap-4 xl:grid-cols-2">
        <section class="min-w-0 space-y-3">
            <h2 class="font-bold">Rekening, e-wallet, dan QRIS</h2>
            <p class="text-sm text-ink-muted">Yang aktif muncul di daftar pembayaran pelanggan. QRIS saat ini mode simulasi (tidak bisa dibayar).</p>
            @foreach ($rekening->push(new \App\Models\MetodePembayaran(['jenis' => 'transfer', 'aktif' => true])) as $r)
                <details class="kartu p-4" @unless ($r->exists) @if ($rekening->count() === 1) open @endif @endunless>
                    <summary class="flex min-h-[44px] cursor-pointer flex-wrap items-center gap-2 font-semibold">
                        @if ($r->exists)
                            <span>{{ $r->nama }}</span><span class="break-all font-mono text-sm text-ink-muted">{{ $r->nomor }}</span>
                            <span class="ml-auto rounded-full px-2 py-0.5 text-sm {{ $r->aktif ? 'bg-primary-100 text-primary-700' : 'bg-red-100 text-berry-600' }}">{{ $r->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        @else
                            <span class="text-primary-700">+ Tambah nomor pembayaran</span>
                        @endif
                    </summary>
                    <form method="POST" action="{{ $r->exists ? route('admin.pengaturan.rekening.ubah', $r) : route('admin.pengaturan.rekening.tambah') }}" class="mt-3 grid gap-3 sm:grid-cols-2">
                        @csrf @if ($r->exists) @method('PUT') @endif
                        @php($id = $r->id ?? 'baru')
                        <label class="block text-sm font-semibold">Jenis
                            <select name="jenis" class="isian mt-1">@foreach (\App\Models\MetodePembayaran::JENIS as $v => $l)<option value="{{ $v }}" @selected($r->jenis === $v)>{{ $l }}</option>@endforeach</select>
                        </label>
                        <label class="block text-sm font-semibold">Nama bank / e-wallet<input name="nama" value="{{ $r->nama }}" required maxlength="50" class="isian mt-1" placeholder="BCA, DANA, QRIS"></label>
                        <label class="block text-sm font-semibold">Nomor rekening / HP / NMID<input name="nomor" value="{{ $r->nomor }}" required maxlength="50" class="isian mt-1"></label>
                        <label class="block text-sm font-semibold">Atas nama<input name="atas_nama" value="{{ $r->atas_nama }}" required maxlength="100" class="isian mt-1"></label>
                        <label class="flex min-h-[44px] items-center gap-3"><input type="checkbox" name="aktif" value="1" @checked($r->aktif) class="h-5 w-5 rounded border-line text-primary-600"> Aktif</label>
                        <button class="btn-utama">{{ $r->exists ? 'Simpan' : 'Tambahkan' }}</button>
                    </form>
                    @if ($r->exists)
                        <form method="POST" action="{{ route('admin.pengaturan.rekening.hapus', $r) }}" class="mt-2" onsubmit="return confirm('Hapus metode pembayaran ini?')">@csrf @method('DELETE')<button class="btn-hapus">Hapus</button></form>
                    @endif
                </details>
            @endforeach
        </section>

        <form method="POST" action="{{ route('admin.pengaturan.info') }}" class="kartu h-fit min-w-0 space-y-4 p-5">
            @csrf @method('PUT')
            <h2 class="font-bold">Info toko di footer</h2>
            <x-isian nama="alamat" label="Alamat toko" :nilai="$info['alamat']" required maxlength="255" />
            <x-isian nama="jam_buka" label="Jam buka" :nilai="$info['jam_buka']" maxlength="100" />
            <x-isian nama="whatsapp" label="WhatsApp (angka saja, mis. 628…)" tipe="tel" inputmode="numeric" :nilai="$info['whatsapp']" />
            <x-isian nama="instagram" label="Username Instagram (tanpa @)" :nilai="$info['instagram']" />
            <x-isian nama="facebook" label="Username halaman Facebook" :nilai="$info['facebook']" />
            <x-isian nama="tiktok" label="Username TikTok (tanpa @)" :nilai="$info['tiktok']" />
            <button class="btn-utama w-full">Simpan info toko</button>
        </form>
    </div>
</x-admin-layout>
