<?php

namespace Modules\Commerce\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Commerce\Tests\Fixtures\PublicIdModel;
use Tests\TestCase;

class HasPublicIdTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('commerce_public_id_test', function (Blueprint $table): void {
            $table->id();
            $table->string('public_id')->unique();
            $table->string('name')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('commerce_public_id_test');

        parent::tearDown();
    }

    public function test_public_id_is_generated_on_create(): void
    {
        $model = PublicIdModel::create(['name' => 'Example']);

        $this->assertNotEmpty($model->public_id);
        $this->assertStringStartsWith('tst_', $model->public_id);
    }

    public function test_public_id_is_the_route_key(): void
    {
        $this->assertSame('public_id', (new PublicIdModel)->getRouteKeyName());
    }

    public function test_existing_public_id_is_not_overwritten(): void
    {
        $model = PublicIdModel::create(['public_id' => 'tst_preassigned123', 'name' => 'Fixed']);

        $this->assertSame('tst_preassigned123', $model->public_id);
    }
}
