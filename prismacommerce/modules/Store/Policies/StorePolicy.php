<?php

namespace Modules\Store\Policies;

use App\Models\User;
use Modules\Store\Models\Store;

class StorePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('stores.view');
    }

    public function view(User $user, Store $store): bool
    {
        return $user->can('stores.view');
    }

    public function create(User $user): bool
    {
        return $user->can('stores.manage');
    }

    public function update(User $user, Store $store): bool
    {
        return $user->can('stores.manage');
    }

    public function delete(User $user, Store $store): bool
    {
        return $user->can('stores.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('stores.manage');
    }
}
