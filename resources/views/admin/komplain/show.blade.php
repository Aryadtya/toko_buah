<x-admin-layout judul="Detail komplain">
    <a href="{{ route('admin.komplain.index') }}" class="tautan">← Semua komplain</a>
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="kartu min-w-0 p-5">
            <div class="flex flex-wrap justify-between gap-2"><h2 class="font-bold">{{ $komplain->jenis->label() }}</h2><x-badge :status="$komplain->status" /></div>
            <p class="text-sm text-ink-muted">{{ $komplain->pesanan->user->name }} · {{ tanggal($komplain->created_at) }}</p>
            <a href="{{ route('admin.pesanan.show', $komplain->pesanan->kode) }}" class="tautan">Pesanan {{ $komplain->pesanan->kode }}</a>
            <p class="text-sm">{{ $komplain->pesanan->detailPesanan->map(fn ($d) => "{$d->nama_buah} × {$d->jumlah}")->join(', ') }}</p>
            <p class="mt-3 whitespace-pre-line break-words">{{ $komplain->deskripsi }}</p>
            @if ($komplain->foto_bukti)<a href="{{ \App\Support\Foto::url($komplain->foto_bukti) }}" target="_blank" rel="noopener"><img src="{{ \App\Support\Foto::url($komplain->foto_bukti) }}" alt="Foto bukti" class="mt-3 max-h-80 rounded-xl object-contain"></a>@endif
        </section>
        <section class="kartu min-w-0 p-5">
            @if (in_array($komplain->status->value, ['baru', 'diproses']))
                <form method="POST" action="{{ route('admin.komplain.update', $komplain) }}" class="space-y-4">
                    @csrf @method('PATCH')
                    <x-isian nama="status" label="Status" tipe="select">
                        @foreach (\App\Enums\StatusKomplain::cases() as $s)
                            @if ($s->value !== 'baru')<option value="{{ $s->value }}" @selected(old('status', 'diproses') === $s->value)>{{ $s->label() }}</option>@endif
                        @endforeach
                    </x-isian>
                    <x-isian nama="tanggapan" label="Tanggapan (wajib saat menutup)" tipe="textarea" :nilai="$komplain->tanggapan" maxlength="2000" />
                    <button class="btn-utama w-full">Simpan tanggapan</button>
                </form>
            @else
                <h2 class="font-bold">Tanggapan</h2>
                <p class="text-sm text-ink-muted">Ditutup {{ tanggal($komplain->ditanggapi_pada) }}</p>
                <p class="mt-2 whitespace-pre-line break-words">{{ $komplain->tanggapan }}</p>
            @endif
        </section>
    </div>
</x-admin-layout>
