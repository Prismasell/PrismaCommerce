<?php

namespace Modules\Theme\Tests\Unit;

use Modules\Theme\Contracts\ThemeRegistryContract;
use Modules\Theme\Enums\ThemeStatus;
use Modules\Theme\Services\CompatibilityChecker;
use Tests\TestCase;

class ThemeRegistryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('prisma-themes.base_path', base_path('tests/Fixtures/themes'));
        config()->set('prisma-themes.cache.enabled', false);
    }

    public function test_discovers_valid_themes_and_skips_invalid_manifests(): void
    {
        $slugs = app(ThemeRegistryContract::class)->all()->pluck('slug')->all();

        $this->assertContains('valid-theme', $slugs);
        $this->assertContains('disabled-theme', $slugs);
        $this->assertContains('incompatible-theme', $slugs);
        // A theme declaring forbidden capabilities is skipped during discovery.
        $this->assertNotContains('forbidden-theme', $slugs);
    }

    public function test_disabled_theme_is_discovered_but_not_activatable(): void
    {
        $disabled = app(ThemeRegistryContract::class)->find('disabled-theme');

        $this->assertNotNull($disabled);
        $this->assertSame(ThemeStatus::Disabled, $disabled->status);
        $this->assertFalse($disabled->status->isActivatable());
    }

    public function test_compatibility_checker_respects_platform_version(): void
    {
        $checker = new CompatibilityChecker('1.0.0');

        $this->assertTrue($checker->satisfies('>=1.0.0'));
        $this->assertFalse($checker->satisfies('>=2.0.0'));
    }
}
