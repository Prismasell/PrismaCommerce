<?php

namespace Modules\Settings\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Tests\TestCase;

class PublicSettingsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_endpoint_returns_only_public_settings(): void
    {
        app(SettingsRepositoryContract::class)->set('general.site_name', 'Public Store');

        $response = $this->getJson('/api/v1/settings/public');

        $response->assertOk();

        $data = $response->json('data');

        // Keys contain literal dots, so assert against the decoded array.
        $this->assertSame('Public Store', $data['general.site_name']);
        $this->assertArrayNotHasKey('general.mail_from_name', $data);
        $this->assertSame('v1', $response->json('meta.version'));
    }

    public function test_public_endpoint_requires_no_authentication(): void
    {
        $this->getJson('/api/v1/settings/public')->assertOk();
    }
}
