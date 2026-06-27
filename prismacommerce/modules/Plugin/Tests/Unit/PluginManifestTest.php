<?php

namespace Modules\Plugin\Tests\Unit;

use Modules\Plugin\Data\PluginManifest;
use Modules\Plugin\Enums\PluginStatus;
use Modules\Plugin\Enums\TrustLevel;
use Modules\Plugin\Exceptions\InvalidPluginManifestException;
use Tests\TestCase;

class PluginManifestTest extends TestCase
{
    private const CAPABILITIES = ['routes', 'migrations', 'settings', 'permissions', 'events', 'hooks', 'admin-menu', 'api'];

    private function make(array $overrides = []): PluginManifest
    {
        return PluginManifest::fromArray(array_merge([
            'name' => 'Sample',
            'slug' => 'sample',
            'version' => '1.0.0',
            'status' => 'active',
            'trust_level' => 'community',
        ], $overrides), '/plugins/sample', self::CAPABILITIES);
    }

    public function test_valid_manifest_hydrates_typed_values(): void
    {
        $manifest = $this->make(['capabilities' => ['hooks'], 'requires' => ['prisma-commerce' => '>=1.0.0']]);

        $this->assertSame('sample', $manifest->slug);
        $this->assertSame(PluginStatus::Active, $manifest->status);
        $this->assertSame(TrustLevel::Community, $manifest->trustLevel);
        $this->assertTrue($manifest->hasCapability('hooks'));
    }

    public function test_status_and_trust_default_to_safest_values(): void
    {
        $manifest = PluginManifest::fromArray([
            'name' => 'Bare',
            'slug' => 'bare',
            'version' => '1.0.0',
        ], '/plugins/bare', self::CAPABILITIES);

        $this->assertSame(PluginStatus::Inactive, $manifest->status);
        $this->assertSame(TrustLevel::Untrusted, $manifest->trustLevel);
    }

    public function test_missing_required_field_is_rejected(): void
    {
        $this->expectException(InvalidPluginManifestException::class);
        PluginManifest::fromArray(['name' => 'No Slug'], '/plugins/x', self::CAPABILITIES);
    }

    public function test_invalid_slug_is_rejected(): void
    {
        $this->expectException(InvalidPluginManifestException::class);
        $this->make(['slug' => 'Invalid Slug']);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->expectException(InvalidPluginManifestException::class);
        $this->make(['status' => 'running']);
    }

    public function test_invalid_trust_level_is_rejected(): void
    {
        $this->expectException(InvalidPluginManifestException::class);
        $this->make(['trust_level' => 'god-mode']);
    }

    public function test_unknown_capability_is_rejected(): void
    {
        $this->expectException(InvalidPluginManifestException::class);
        $this->make(['capabilities' => ['filesystem']]);
    }
}
