<?php

namespace Modules\Plugin\Tests\Unit;

use Modules\Plugin\Contracts\PluginRegistryContract;
use Modules\Plugin\Enums\PluginStatus;
use Modules\Plugin\Services\CompatibilityChecker;
use Tests\TestCase;

class PluginRegistryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('prisma-plugins.base_path', base_path('tests/Fixtures/plugins'));
        config()->set('prisma-plugins.cache.enabled', false);
    }

    public function test_discovers_valid_plugins_and_skips_invalid_manifests(): void
    {
        $plugins = app(PluginRegistryContract::class)->all();

        $slugs = $plugins->pluck('slug')->all();

        $this->assertContains('valid-plugin', $slugs);
        $this->assertContains('disabled-plugin', $slugs);
        $this->assertContains('incompatible-plugin', $slugs);
        // InvalidPlugin (missing version) is skipped, not fatal.
        $this->assertNotContains('invalid-plugin', $slugs);
    }

    public function test_disabled_plugin_is_discovered_but_marked_disabled(): void
    {
        $disabled = app(PluginRegistryContract::class)->find('disabled-plugin');

        $this->assertNotNull($disabled);
        $this->assertSame(PluginStatus::Disabled, $disabled->status);
        $this->assertFalse($disabled->status->isBootable());
    }

    public function test_compatibility_checker_respects_platform_version(): void
    {
        $checker = new CompatibilityChecker('1.0.0');

        $this->assertTrue($checker->satisfies('>=1.0.0'));
        $this->assertTrue($checker->satisfies('*'));
        $this->assertTrue($checker->satisfies(null));
        $this->assertFalse($checker->satisfies('>=2.0.0'));
        $this->assertFalse($checker->satisfies('<1.0.0'));
    }
}
