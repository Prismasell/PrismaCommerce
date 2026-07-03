<?php

namespace Modules\Variant\Policies;

use App\Models\User;
use Modules\Variant\Models\ProductVariant;

class VariantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('variants.view');
    }

    public function view(User $user, ProductVariant $variant): bool
    {
        return $user->can('variants.view');
    }

    public function create(User $user): bool
    {
        return $user->can('variants.manage');
    }

    public function update(User $user, ProductVariant $variant): bool
    {
        return $user->can('variants.manage');
    }

    public function delete(User $user, ProductVariant $variant): bool
    {
        return $user->can('variants.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('variants.manage');
    }
}
