<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\UsahaPariwisata;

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
        // Berbagi metrik global jumlah usaha terverifikasi ke seluruh layout
        View::composer('layouts.app', function ($view) {
            $view->with('globalTotalVerified', UsahaPariwisata::verified()->count());
        });
    }
}
