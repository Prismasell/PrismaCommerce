<?php

namespace Modules\Permission\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Permission\Policies\PermissionPolicy;
use Modules\Permission\Policies\RolePolicy;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/permissions.php', 'prisma-permission');
    }

    public function boot(): void
    {
        // Super Admin bypasses every permission check. Returning null lets the
        // normal gate/policy resolution continue for everyone else.
        $superAdminRole = config('prisma-permission.super_admin_role', 'Super Admin');

        Gate::before(function ($user, string $ability) use ($superAdminRole): ?bool {
            if (method_exists($user, 'hasRole') && $user->hasRole($superAdminRole)) {
                return true;
            }

            return null;
        });

        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
    }
}
