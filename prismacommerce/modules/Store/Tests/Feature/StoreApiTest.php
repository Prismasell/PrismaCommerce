<?php

namespace Modules\Store\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Store\Database\Seeders\DefaultStoreSeeder;
use Tests\TestCase;

class StoreApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_endpoint_returns_public_config_in_the_envelope(): void
    {
        $this->seed(DefaultStoreSeeder::class);

        $response = $this->getJson('/api/v1/store');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.version', 'v1')
            ->assertJsonPath('data.slug', 'default')
            ->assertJsonStructure([
                'data' => ['id', 'name', 'slug', 'currency', 'locale', 'timezone'],
            ]);

        // Public id only — never the internal database id.
        $this->assertStringStartsWith('store_', $response->json('data.id'));
    }

    public function test_store_endpoint_returns_404_envelope_when_no_store(): void
    {
        $this->getJson('/api/v1/store')
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('meta.version', 'v1');
    }
}
