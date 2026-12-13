<?php

namespace App\Providers;

use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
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
        // List pages cache their data for 30s; bump the version on any write so a new entry shows immediately.
        foreach ([Patient::class, Visit::class, Medicine::class, Treatment::class, Payment::class] as $model) {
            $bump = function () {
                Cache::forever('data:version', (int) Cache::get('data:version', 1) + 1);
            };

            $model::saved($bump);
            $model::deleted($bump);
        }

        // Count for the sidebar badge; one query per cache window, refreshed by the version bump above.
        View::composer('components.app-layout', function ($view) {
            $view->with('pendingPaymentsCount', Cache::remember(
                'payments:pending-count:' . Cache::get('data:version', 1),
                300,
                fn () => Payment::where('is_paid', false)->count()
            ));
        });
    }
}
