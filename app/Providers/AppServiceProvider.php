<?php

namespace App\Providers;

use App\Enums\StatusPesanan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Services\Payment\MidtransGateway;
use App\Services\Payment\PaymentGateway;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, MidtransGateway::class);
    }

    public function boot(): void
    {
        if (config('toko.paksa_https')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $pelanggan = $user && ! $user->isAdmin();
            $view->with('jumlahKeranjang', $pelanggan ? (int) $user->keranjang()->sum('jumlah') : 0);
            $view->with('notifPesanan', $pelanggan ? $user->pesanan()->where('notif_kirim', true)->count() : 0);
            $view->with('toko', Pengaturan::semua());
        });

        // Jumlah pembayaran yang menunggu dicek, untuk menu admin.
        View::composer('layouts.admin', function ($view) {
            $view->with('perluDicek', Pesanan::where('status', StatusPesanan::MENUNGGU_PEMBAYARAN)
                ->whereHas('pembayaran', fn ($q) => $q->whereNotNull('dilaporkan_pada'))->count());
        });
    }
}
