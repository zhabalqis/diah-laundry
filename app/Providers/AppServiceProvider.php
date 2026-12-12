<?php

namespace App\Providers;

use App\Services\SpkService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data notifikasi (lonceng di samping Admin) untuk semua halaman yang memakai layout utama
        View::composer('layouts.app', function ($view) {
            $notif = null;
            if (auth()->check()) {
                try {
                    $notif = app(SpkService::class)->notifikasi();
                } catch (\Throwable $e) {
                    $notif = null; // misalnya migrasi belum dijalankan
                }
            }
            $view->with('notif', $notif);
        });
    }
}
