<?php

namespace Modules\Admin\Tests\Unit;

use App\Prisma\Modules\ModuleManifestLoader;
use Tests\TestCase;

class AdminModuleManifestTest extends TestCase
{
    public function test_admin_module_manifest_is_valid_for_registry_discovery(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/Admin/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('Admin', $manifest->name);
        $this->assertSame('admin', $manifest->slug);
        $this->assertSame('core', $manifest->layer);
        $this->assertTrue($manifest->enabled);
        $this->assertSame(['core'], $manifest->dependencies);
        $this->assertSame([
            'Modules\\Admin\\Providers\\AdminServiceProvider',
        ], $manifest->providers);
    }

    public function test_admin_module_does_not_add_routes_migrations_or_filament_resources(): void
    {
        $this->assertDirectoryDoesNotExist(base_path('modules/Admin/Routes'));
        $this->assertDirectoryDoesNotExist(base_path('modules/Admin/Database/Migrations'));
        $this->assertDirectoryDoesNotExist(base_path('modules/Admin/Filament'));
    }
}
