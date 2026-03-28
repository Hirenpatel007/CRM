<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // Admin gate
        Gate::define('admin', function (User $user) {
            return $user->isAdmin();
        });

        // Manager gate
        Gate::define('manage', function (User $user) {
            return $user->canManage();
        });

        // View any users gate
        Gate::define('viewAny-users', function (User $user) {
            return $user->isAdmin();
        });

        // Export gate
        Gate::define('export', function (User $user) {
            return in_array($user->role, ['admin', 'manager']);
        });

        // Import gate
        Gate::define('import', function (User $user) {
            return in_array($user->role, ['admin', 'manager']);
        });

        // Delete gate
        Gate::define('delete', function (User $user) {
            return in_array($user->role, ['admin', 'manager']);
        });

        // Settings gate
        Gate::define('manage-settings', function (User $user) {
            return $user->isAdmin();
        });
    }
}