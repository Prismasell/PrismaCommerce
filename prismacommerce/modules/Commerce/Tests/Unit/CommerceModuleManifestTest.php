<?php

namespace Modules\Commerce\Tests\Unit;

use App\Prisma\Modules\ModuleManifestLoader;
use Modules\Commerce\Enums\RoundingMode;
use Modules\Commerce\Exceptions\CommerceException;
use Modules\Commerce\Exceptions\CurrencyMismatchException;
use Tests\TestCase;

class CommerceModuleManifestTest extends TestCase
{
    public function test_commerce_module_manifest_is_valid(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/Commerce/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('Commerce', $manifest->name);
        $this->assertSame('commerce', $manifest->slug);
        $this->assertSame('commerce', $manifest->layer);
        $this->assertSame(['core'], $manifest->dependencies);
    }

    public function test_commerce_module_adds_no_persistence_routes_or_filament(): void
    {
        // M1B-02 adds Database/ for migration-standard macros, but no actual
        // migrations (persistence), routes, or Filament resources.
        $this->assertDirectoryDoesNotExist(base_path('modules/Commerce/Database/Migrations'));
        $this->assertDirectoryDoesNotExist(base_path('modules/Commerce/Routes'));
        $this->assertDirectoryDoesNotExist(base_path('modules/Commerce/Filament'));
    }

    public function test_rounding_mode_maps_to_php_constants(): void
    {
        $this->assertSame(PHP_ROUND_HALF_UP, RoundingMode::HalfUp->phpMode());
        $this->assertSame(PHP_ROUND_HALF_EVEN, RoundingMode::HalfEven->phpMode());
    }

    public function test_commerce_exceptions_share_a_base_type(): void
    {
        $this->assertInstanceOf(CommerceException::class, CurrencyMismatchException::between('USD', 'EUR'));
    }
}
