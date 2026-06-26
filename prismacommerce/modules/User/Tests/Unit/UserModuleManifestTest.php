<?php

namespace Modules\User\Tests\Unit;

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use App\Prisma\Modules\ModuleManifestLoader;
use Tests\TestCase;

class UserModuleManifestTest extends TestCase
{
    public function test_user_module_manifest_is_valid_and_depends_on_permission(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/User/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('User', $manifest->name);
        $this->assertSame('user', $manifest->slug);
        $this->assertSame('core', $manifest->layer);
        $this->assertSame(['permission'], $manifest->dependencies);
    }

    public function test_permission_module_loads_before_user_module(): void
    {
        $order = app(ModuleRegistryContract::class)->ordered()->pluck('slug')->all();

        $this->assertContains('permission', $order);
        $this->assertContains('user', $order);
        $this->assertLessThan(
            array_search('user', $order, true),
            array_search('permission', $order, true),
            'Permission module must load before the User module.',
        );
    }
}
