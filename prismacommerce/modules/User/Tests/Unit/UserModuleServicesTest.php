<?php

namespace Modules\User\Tests\Unit;

use App\Models\User;
use Modules\User\Contracts\TokenAbilityRegistryContract;
use Modules\User\Contracts\TwoFactorAuthenticationContract;
use Tests\TestCase;

class UserModuleServicesTest extends TestCase
{
    public function test_token_ability_registry_exposes_admin_scopes(): void
    {
        $registry = app(TokenAbilityRegistryContract::class);

        $this->assertTrue($registry->has('admin:read'));
        $this->assertTrue($registry->has('admin:write'));
        $this->assertContains('users:write', $registry->abilities());
    }

    public function test_user_implements_mfa_ready_contract(): void
    {
        $user = new User();

        $this->assertInstanceOf(TwoFactorAuthenticationContract::class, $user);
        $this->assertFalse($user->hasTwoFactorEnabled());

        $user->two_factor_confirmed_at = now();
        $this->assertTrue($user->hasTwoFactorEnabled());
    }

    public function test_password_and_two_factor_secrets_are_hidden(): void
    {
        $user = new User([
            'name' => 'Hidden',
            'email' => 'hidden@example.com',
        ]);
        $user->password = 'secret-hash';
        $user->two_factor_secret = 'totp-secret';
        $user->two_factor_recovery_codes = 'codes';

        $array = $user->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('two_factor_secret', $array);
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $array);
    }
}
