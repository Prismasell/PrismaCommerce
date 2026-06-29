<?php

namespace Modules\Commerce\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationMacrosTest extends TestCase
{
    protected function tearDown(): void
    {
        Schema::dropIfExists('commerce_macro_test');

        parent::tearDown();
    }

    public function test_macros_build_standard_columns(): void
    {
        Schema::create('commerce_macro_test', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->storeId();
            $table->money('total');
        });

        $this->assertTrue(Schema::hasColumns('commerce_macro_test', [
            'public_id',
            'store_id',
            'total_minor',
            'total_currency',
        ]));
    }

    public function test_store_id_is_nullable_and_money_currency_is_optional(): void
    {
        Schema::create('commerce_macro_test', function (Blueprint $table): void {
            $table->id();
            $table->publicId();
            $table->storeId();
            $table->money('total');
        });

        // store_id nullable and total_minor defaults to 0; currency optional.
        $id = DB::table('commerce_macro_test')->insertGetId(['public_id' => 'tst_inserted123']);

        $row = DB::table('commerce_macro_test')->find($id);

        $this->assertNull($row->store_id);
        $this->assertSame(0, (int) $row->total_minor);
        $this->assertNull($row->total_currency);
    }
}
