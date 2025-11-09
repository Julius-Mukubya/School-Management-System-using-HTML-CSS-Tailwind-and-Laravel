<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class PermissionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            // Super Admin bypasses all gate checks
            Gate::before(function ($user, $ability) {
                if ($user->hasRole('Super Admin')) {
                    return true;
                }
            });

            // Register all permissions as gates
            Permission::all()->each(function ($permission) {
                Gate::define($permission->permission_name, function ($user) use ($permission) {
                    return $user->hasPermission($permission->permission_name);
                });
            });

            // Define role-based gates
            Gate::define('admin', function ($user) {
                return $user->hasAnyRole(['Admin', 'Super Admin']);
            });

            Gate::define('super-admin', function ($user) {
                return $user->hasRole('Super Admin');
            });

            Gate::define('teacher', function ($user) {
                return $user->hasRole('Teacher');
            });

            Gate::define('student', function ($user) {
                return $user->hasRole('Student');
            });

            Gate::define('bursar', function ($user) {
                return $user->hasRole('Bursar');
            });

        } catch (\Exception $e) {
            // Handle case where database is not yet migrated
        }
    }
}
