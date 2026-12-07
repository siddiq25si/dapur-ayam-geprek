<?php

namespace App\Providers;

use App\Models\PengaturanWeb;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.partials.footer', static function ($view): void {
            $view->with('infoToko', PengaturanWeb::query()->first());
        });
    }
}
