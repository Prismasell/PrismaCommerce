<?php

namespace Modules\User\Contracts;

/**
 * MFA-ready contract. Implemented by the admin User model so later milestones
 * can add a full two-factor flow without changing how the rest of the platform
 * asks "is MFA enabled for this user?".
 */
interface TwoFactorAuthenticationContract
{
    public function hasTwoFactorEnabled(): bool;
}
