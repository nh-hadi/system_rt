<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if (str_starts_with((string) config('app.url'), 'https://') || request()->header('X-Forwarded-Proto') === 'https' || request()->isSecure()) {
            URL::forceScheme('https');
        }

        // Auto-provisioning: Pastikan kolom status pembayaran_iurans mendukung status 'Ditolak'
        try {
            static $pembayaranStatusAltered = false;
            if (!$pembayaranStatusAltered && !\Illuminate\Support\Facades\Cache::has('pembayaran_iurans_status_v2_altered')) {
                if (\Illuminate\Support\Facades\Schema::hasTable('pembayaran_iurans')) {
                    \Illuminate\Support\Facades\DB::statement("ALTER TABLE `pembayaran_iurans` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Lunas'");
                    \Illuminate\Support\Facades\Cache::forever('pembayaran_iurans_status_v2_altered', true);
                    $pembayaranStatusAltered = true;
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika DB belum siap atau sedang migrasi
        }
    }
}
