<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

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
     *
     * Shares settings globally as $appSettings for all Blade views.
     * Safe if the 'settings' table doesn't exist yet.
     */
    public function boot(): void
    {
        // Optionally keep for older MySQL versions:
        // Schema::defaultStringLength(191);

        $values = [];

        try {
            if (Schema::hasTable('settings')) {
                $values = Setting::allCached(); // returns key => value array
            }
        } catch (\Throwable $e) {
            // Swallow errors during early boot (e.g., before migrations)
            $values = [];
        }

        View::share('appSettings', (object) $values);
}
}