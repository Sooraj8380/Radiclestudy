<?php

namespace App\Providers;

use App\Http\Controllers\Admin\AdminNotificationController;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Share notification badge counts with the admin layout
        View::composer('admin.layout', function ($view) {
            try {
                $counts = AdminNotificationController::getNotificationCounts();
            } catch (\Throwable $e) {
                $counts = [
                    'followup_tomorrow'  => 0,
                    'followup_today'     => 0,
                    'followup_missed'    => 0,
                    'followup_total'     => 0,
                    'payment_defaulters' => 0,
                    'total'              => 0,
                ];
            }
            $view->with('adminNotificationCounts', $counts);
        });
    }
}
