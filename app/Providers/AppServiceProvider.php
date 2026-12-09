<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\UsahaPariwisata;
use App\Models\LaporanUsaha;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Berbagi metrik global jumlah usaha terverifikasi ke seluruh layout publik
        View::composer('layouts.app', function ($view) {
            $view->with('globalTotalVerified', UsahaPariwisata::verified()->count());
        });

        // Berbagi metrik jumlah laporan menunggu verifikasi & daftar laporan terbaru ke seluruh layout admin
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'totalLaporanMenunggu' => LaporanUsaha::menunggu()->count(),
                'laporanTerbaru' => LaporanUsaha::with('usahaPariwisata')
                    ->latest('id_laporan')
                    ->take(5)
                    ->get(),
            ]);
        });
    }
}
