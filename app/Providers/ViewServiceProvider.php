<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Custom Blade directives
        Blade::directive('currency', function ($expression) {
            return "<?php echo format_currency($expression); ?>";
        });

        Blade::directive('initials', function ($expression) {
            return "<?php echo get_initials($expression); ?>";
        });

        Blade::directive('stageColor', function ($expression) {
            return "<?php echo get_stage_color($expression); ?>";
        });

        Blade::directive('priorityColor', function ($expression) {
            return "<?php echo get_priority_color($expression); ?>";
        });

        Blade::directive('statusColor', function ($expression) {
            return "<?php echo get_status_color($expression); ?>";
        });

        // Role-based directives
        Blade::if('admin', function () {
            return auth()->check() && auth()->user()->isAdmin();
        });

        Blade::if('manager', function () {
            return auth()->check() && auth()->user()->canManage();
        });

        Blade::if('role', function ($role) {
            return auth()->check() && auth()->user()->role === $role;
        });
    }
}