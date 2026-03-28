<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::defaultView('vendor.pagination.default');

        // Share global data with all views
        View::composer('layouts.app', function ($view) {
            try {
                $globalSettings = Setting::pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                $globalSettings = [];
            }
            $view->with('globalSettings', $globalSettings);
        });
    }
}