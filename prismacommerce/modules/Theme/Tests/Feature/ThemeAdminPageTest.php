<?php

namespace Modules\Theme\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Modules\Theme\Filament\Pages\Themes;
use Modules\Theme\ThemeManager;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ThemeAdminPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_themes_page_is_visible_to_authorized_admin(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)
            ->get('/admin/themes')
            ->assertSuccessful()
            ->assertSee('Default');
    }

    public function test_themes_page_is_forbidden_without_permission(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/themes')
            ->assertForbidden();
    }

    public function test_activate_action_changes_the_active_theme(): void
    {
        config()->set('prisma-themes.base_path', base_path('tests/Fixtures/themes'));
        config()->set('prisma-themes.cache.enabled', false);
        config()->set('prisma-themes.default_theme', 'valid-theme');

        $admin = User::factory()->create()->assignRole('Super Admin');

        Livewire::actingAs($admin)
            ->test(Themes::class)
            ->call('activate', 'alt-theme');

        $this->assertSame('alt-theme', app(ThemeManager::class)->activeSlug());
    }

    public function test_themes_permissions_are_aggregated_from_the_manifest(): void
    {
        foreach (['themes.view', 'themes.manage'] as $permission) {
            $this->assertTrue(
                Permission::where('name', $permission)->exists(),
            );
        }
    }
}
