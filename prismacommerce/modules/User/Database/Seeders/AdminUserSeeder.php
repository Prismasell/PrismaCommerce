<?php

namespace Modules\User\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Ensure roles/permissions exist, then grant Super Admin to any existing
     * admin user that has no role yet. This keeps the bootstrap admin account
     * able to reach the panel once `admin.access` gating is enforced.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        User::query()
            ->doesntHave('roles')
            ->get()
            ->each(fn (User $user) => $user->assignRole('Super Admin'));
    }
}
