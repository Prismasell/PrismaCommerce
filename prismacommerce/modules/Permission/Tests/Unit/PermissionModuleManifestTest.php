<?php

namespace Modules\Permission\Tests\Unit;

use App\Prisma\Modules\ModuleManifestLoader;
use Tests\TestCase;

class PermissionModuleManifestTest extends TestCase
{
    public function test_permission_module_manifest_is_valid_for_registry_discovery(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/Permission/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('Permission', $manifest->name);
        $this->assertSame('permission', $manifest->slug);
        $this->assertSame('core', $manifest->layer);
        $this->assertTrue($manifest->enabled);
        $this->assertSame(['core'], $manifest->dependencies);
        $this->assertContains('admin.access', $manifest->permissions);
        $this->assertSame([
            'Modules\\Permission\\Providers\\PermissionServiceProvider',
        ], $manifest->providers);
    }

    public function test_permission_module_does_not_add_routes(): void
    {
        $this->assertDirectoryDoesNotExist(base_path('modules/Permission/Routes'));
    }
}
