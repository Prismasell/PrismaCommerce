<?php

namespace Modules\Variant\Policies;

use App\Models\User;
use Modules\Variant\Models\Attribute;

class AttributePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('attributes.view');
    }

    public function view(User $user, Attribute $attribute): bool
    {
        return $user->can('attributes.view');
    }

    public function create(User $user): bool
    {
        return $user->can('attributes.manage');
    }

    public function update(User $user, Attribute $attribute): bool
    {
        return $user->can('attributes.manage');
    }

    public function delete(User $user, Attribute $attribute): bool
    {
        return $user->can('attributes.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('attributes.manage');
    }
}
