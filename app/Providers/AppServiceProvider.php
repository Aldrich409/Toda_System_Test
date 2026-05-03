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
        // Tell Filament to add the Manifest and Service Worker script to the head of the dashboard
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            \Filament\View\PanelsRenderHook::HEAD_END,
            fn (): string => '
                <link rel="manifest" href="/manifest.json">
                <meta name="theme-color" content="#2563eb">
                <link rel="apple-touch-icon" href="/images/logo.png">
                <script>
                    if ("serviceWorker" in navigator) {
                        window.addEventListener("load", () => {
                            navigator.serviceWorker.register("/sw.js");
                        });
                    }
                </script>
            '
        );
    }
}
