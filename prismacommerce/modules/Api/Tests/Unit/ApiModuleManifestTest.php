<?php

namespace Modules\Api\Tests\Unit;

use App\Prisma\Modules\ModuleManifestLoader;
use Tests\TestCase;

class ApiModuleManifestTest extends TestCase
{
    public function test_api_module_manifest_is_valid(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/Api/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('Api', $manifest->name);
        $this->assertSame('api', $manifest->slug);
        $this->assertSame('integration', $manifest->layer);
        $this->assertSame(['core', 'permission'], $manifest->dependencies);
    }
}
