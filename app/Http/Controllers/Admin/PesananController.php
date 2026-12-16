<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetodeBayar;
use App\Enums\StatusKirim;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Http\Controllers\Controller;
use App\Http\Requests\AksiPesananRequest;
use App\Models\Pesanan;
use App\Services\PembayaranService;
use App\Services\PesananService;
use App\Support\Pencarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => ['nullable', 'string'],
            'metode' => ['nullable', 'string'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $status = StatusPesanan::tryFrom($filter['status'] ?? '');
        $metode = MetodeBayar::tryFrom($filter['metode'] ?? '');
        $q = addcslashes(trim($filter['q'] ?? ''), '%_\\');

        return view('admin.pesanan.index', [
            'filter' => $filter,
            'pesanan' => Pesanan::with('user', 'pembayaran')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($metode, fn ($query) => $query->whereHas('pembayaran', fn ($p) => $p->where('metode', $metode)))
                ->when($filter['dari'] ?? null, fn ($query, $d) => $query->whereDate('created_at', '>=', $d))
                ->when($filter['sampai'] ?? null, fn ($query, $d) => $query->whereDate('created_at', '<=', $d))
                ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('kode', Pencarian::like(), "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', Pencarian::like(), "%{$q}%"))))
                ->latest()->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        return view('admin.pesanan.show', ['pesanan' => $pesanan->load('user', 'detailPesanan', 'pengiriman', 'pembayaran', 'komplain')]);
    }

    public function update(AksiPesananRequest $request, Pesanan $pesanan, PesananService $service)
    {
        $pesan = match ($request->validated('aksi')) {
            'kirim' => [$service->kirim($pesanan), 'Pesanan ditandai dikirim.'][1],
            'batal' => [$this->batalkan($pesanan, $service), 'Pesanan dibatalkan dan stok dikembalikan.'][1],
            'lunas' => [$service->tandaiLunas($pesanan), 'Pembayaran ditandai lunas.'][1],
            'konfirmasi' => [$this->konfirmasi($pesanan, app(PembayaranService::class)), 'Pembayaran dikonfirmasi, pesanan diproses.'][1],
            'tolak' => [$this->tolak($pesanan, $service), 'Pesanan ditolak dan stok dikembalikan.'][1],
            'kurir' => [$this->simpanKurir($request, $pesanan), 'Data kurir disimpan.'][1],
        };

        return back()->with('success', $pesan);
    }

    /** Untuk pembayaran ke rekening toko; Midtrans dilunasi oleh webhook. */
    private function konfirmasi(Pesanan $pesanan, PembayaranService $service): void
    {
        if (! $pesanan->pembayaran->manual()) {
            throw new AturanBisnis('Pembayaran ini tidak dikonfirmasi manual.');
        }
        $service->lunasi($pesanan);
    }

    private function tolak(Pesanan $pesanan, PesananService $service): void
    {
        DB::transaction(function () use ($pesanan, $service) {
            $terbaru = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            if ($terbaru->status !== StatusPesanan::MENUNGGU_PEMBAYARAN || ! $terbaru->pembayaran->manual()) {
                throw new AturanBisnis('Pesanan ini tidak sedang menunggu konfirmasi pembayaran.');
            }
            $service->batalkan($pesanan, StatusPembayaran::GAGAL);
        });
    }

    private function batalkan(Pesanan $pesanan, PesananService $service): void
    {
        DB::transaction(function () use ($pesanan, $service) {
            if (Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id)->status !== StatusPesanan::DIPROSES) {
                throw new AturanBisnis('Admin hanya bisa membatalkan pesanan yang sedang diproses.');
            }
            $service->batalkan($pesanan);
        });
    }

    private function simpanKurir(AksiPesananRequest $request, Pesanan $pesanan): void
    {
        DB::transaction(function () use ($request, $pesanan) {
            $pesanan = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            $pilihan = self::statusKirimTersedia($pesanan->status);
            if (! $pilihan) {
                throw new AturanBisnis('Data kurir tidak bisa diubah pada status pesanan ini.');
            }

            $data = $request->safe()->only('no_referensi', 'catatan_kurir', 'status_kirim');
            if (empty($data['status_kirim'])) {
                unset($data['status_kirim']);
            } elseif (! in_array(StatusKirim::from($data['status_kirim']), $pilihan, true)) {
                throw new AturanBisnis('Status pengiriman tidak sesuai dengan status pesanan.');
            }
            $pesanan->pengiriman->update($data);
        });
    }

    /** "Dalam perjalanan" hanya tercapai lewat aksi kirim. */
    public static function statusKirimTersedia(StatusPesanan $status): array
    {
        return match ($status) {
            StatusPesanan::DIPROSES => [StatusKirim::BELUM_DIPESAN, StatusKirim::KURIR_DIPESAN],
            StatusPesanan::DIKIRIM => [StatusKirim::DALAM_PERJALANAN, StatusKirim::TERKIRIM],
            default => [],
        };
    }
}
