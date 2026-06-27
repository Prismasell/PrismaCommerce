<?php

namespace Modules\Api\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Tests\TestCase;

class AdminApiAccessTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/v1/admin/diagnostics';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_unauthenticated_request_is_rejected_with_envelope(): void
    {
        $this->getJson(self::URL)
            ->assertUnauthorized()
            ->assertJson(['success' => false])
            ->assertJsonPath('meta.version', 'v1');
    }

    public function test_non_json_request_still_receives_the_json_envelope(): void
    {
        // A request without an Accept: application/json header must not redirect
        // to a web login route; it must return the JSON 401 envelope.
        $this->get(self::URL)
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('meta.version', 'v1');
    }

    public function test_user_without_permission_is_forbidden(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['admin:read']);

        $this->getJson(self::URL)
            ->assertForbidden()
            ->assertJson(['success' => false]);
    }

    public function test_token_without_required_ability_is_forbidden(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        // Token lacks the admin:read ability.
        Sanctum::actingAs($admin, ['some:other']);

        $this->getJson(self::URL)->assertForbidden();
    }

    public function test_authorized_admin_with_ability_succeeds(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        Sanctum::actingAs($admin, ['admin:read']);

        $this->getJson(self::URL)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.version', 'v1');
    }
}
