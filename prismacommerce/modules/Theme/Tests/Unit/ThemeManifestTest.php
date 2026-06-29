<?php

namespace Modules\Theme\Tests\Unit;

use Modules\Theme\Data\ThemeManifest;
use Modules\Theme\Enums\ThemeStatus;
use Modules\Theme\Enums\TrustLevel;
use Modules\Theme\Exceptions\InvalidThemeManifestException;
use Tests\TestCase;

class ThemeManifestTest extends TestCase
{
    private const CAPABILITIES = ['sections', 'blocks', 'layouts', 'assets', 'components', 'templates', 'settings'];

    private function make(array $overrides = []): ThemeManifest
    {
        return ThemeManifest::fromArray(array_merge([
            'name' => 'Sample',
            'slug' => 'sample',
            'version' => '1.0.0',
            'status' => 'available',
            'trust_level' => 'official',
        ], $overrides), '/themes/sample', self::CAPABILITIES);
    }

    public function test_valid_manifest_hydrates_typed_values(): void
    {
        $manifest = $this->make([
            'capabilities' => ['sections'],
            'supports' => ['products'],
            'parent' => 'base',
            'sections' => ['header'],
        ]);

        $this->assertSame('sample', $manifest->slug);
        $this->assertSame(ThemeStatus::Available, $manifest->status);
        $this->assertSame(TrustLevel::Official, $manifest->trustLevel);
        $this->assertTrue($manifest->hasParent());
        $this->assertSame('base', $manifest->parent);
        $this->assertSame(['header'], $manifest->sections);
    }

    public function test_status_and_trust_default_to_safe_values(): void
    {
        $manifest = ThemeManifest::fromArray([
            'name' => 'Bare', 'slug' => 'bare', 'version' => '1.0.0',
        ], '/themes/bare', self::CAPABILITIES);

        $this->assertSame(ThemeStatus::Available, $manifest->status);
        $this->assertSame(TrustLevel::Untrusted, $manifest->trustLevel);
    }

    public function test_missing_required_field_is_rejected(): void
    {
        $this->expectException(InvalidThemeManifestException::class);
        ThemeManifest::fromArray(['name' => 'No Slug'], '/themes/x', self::CAPABILITIES);
    }

    public function test_invalid_status_and_trust_are_rejected(): void
    {
        $this->expectException(InvalidThemeManifestException::class);
        $this->make(['status' => 'live']);
    }

    public function test_theme_cannot_declare_api_permission_or_migration_capabilities(): void
    {
        foreach (['api', 'permissions', 'migrations', 'routes'] as $capability) {
            try {
                $this->make(['capabilities' => [$capability]]);
                $this->fail("Capability [{$capability}] should have been rejected.");
            } catch (InvalidThemeManifestException) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_invalid_structure_definition_is_rejected(): void
    {
        $this->expectException(InvalidThemeManifestException::class);
        $this->make(['sections' => 'not-an-array']);
    }
}
