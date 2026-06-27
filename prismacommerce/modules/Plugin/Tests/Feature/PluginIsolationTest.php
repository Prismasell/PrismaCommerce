<?php

namespace Modules\Plugin\Tests\Feature;

use Modules\Plugin\Enums\PluginState;
use Modules\Plugin\PluginManager;
use Tests\TestCase;

class PluginIsolationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('prisma-plugins.base_path', base_path('tests/Fixtures/plugins-boot'));
        config()->set('prisma-plugins.cache.enabled', false);
        config()->set('prisma-plugins.platform_version', '1.0.0');
    }

    public function test_plugin_states_are_resolved_and_broken_plugins_are_isolated(): void
    {
        $manager = app(PluginManager::class);
        $manager->boot();

        // Active + compatible plugin booted and registered its binding.
        $this->assertTrue($this->app->bound('plugin.good.booted'));
        $this->assertSame(PluginState::Booted, $manager->diagnosticFor('good-plugin')->state);

        // Broken plugin is contained, not fatal.
        $broken = $manager->diagnosticFor('broken-plugin');
        $this->assertSame(PluginState::Errored, $broken->state);
        $this->assertStringContainsString('boom', (string) $broken->message);

        // Disabled / incompatible / missing-dependency plugins never boot.
        $this->assertSame(PluginState::Disabled, $manager->diagnosticFor('disabled-boot-plugin')->state);
        $this->assertSame(PluginState::Incompatible, $manager->diagnosticFor('incompatible-boot-plugin')->state);
        $this->assertSame(PluginState::MissingDependency, $manager->diagnosticFor('dependent-plugin')->state);
    }

    public function test_application_remains_functional_after_a_plugin_errors(): void
    {
        app(PluginManager::class)->boot();

        // A broken plugin must not break the rest of the platform.
        $this->getJson('/api/v1/ping')->assertOk();
    }
}
