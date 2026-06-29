<?php

namespace Modules\Theme\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Theme\Exceptions\CannotActivateThemeException;
use Modules\Theme\ThemeManager;
use Tests\TestCase;

class ThemeManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('prisma-themes.base_path', base_path('tests/Fixtures/themes'));
        config()->set('prisma-themes.cache.enabled', false);
        config()->set('prisma-themes.default_theme', 'valid-theme');
    }

    private function manager(): ThemeManager
    {
        return app(ThemeManager::class);
    }

    public function test_activate_persists_the_active_theme(): void
    {
        $this->manager()->activate('valid-theme');

        $this->assertSame('valid-theme', $this->manager()->activeSlug());
    }

    public function test_preview_does_not_change_the_active_theme(): void
    {
        $this->manager()->activate('valid-theme');

        $previewed = $this->manager()->preview('alt-theme');

        $this->assertSame('alt-theme', $previewed->slug);
        // Critical: previewing must NOT change what is active.
        $this->assertSame('valid-theme', $this->manager()->activeSlug());
    }

    public function test_disabled_incompatible_or_missing_themes_cannot_be_activated(): void
    {
        foreach (['disabled-theme', 'incompatible-theme', 'ghost-theme'] as $slug) {
            try {
                $this->manager()->activate($slug);
                $this->fail("Activating [{$slug}] should have failed.");
            } catch (CannotActivateThemeException) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_resolve_falls_back_to_default_when_active_theme_is_broken(): void
    {
        // Simulate a theme that was active but is now disabled.
        app(SettingsRepositoryContract::class)->set('theme.active', 'disabled-theme');

        $resolved = $this->manager()->resolveActiveTheme();

        $this->assertNotNull($resolved);
        $this->assertSame('valid-theme', $resolved->slug);
    }
}
