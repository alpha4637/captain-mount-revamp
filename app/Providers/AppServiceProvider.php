<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $whatsappConfig = \App\Models\WhatsAppConfig::where('is_navbar', 1)->first();
            $pages = \App\Models\Page::orderBy('title')->get();
            $view->with('whatsappConfig', $whatsappConfig)->with('pages', $pages);
        });
    }
}
