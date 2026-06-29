<?php

namespace Modules\Commerce\Database;

use Illuminate\Database\Schema\Blueprint;

/**
 * Registers reusable schema macros encoding the frozen Database Standards, so
 * every commerce module builds tables consistently:
 *
 *   $table->publicId();        // unique public-facing id column
 *   $table->storeId();         // nullable, indexed, multi-store-ready owner
 *   $table->money('total');    // minor-unit integer + ISO 4217 currency code
 *
 * No tables are created here — these are the standards modules use later.
 */
class MigrationMacros
{
    public static function register(): void
    {
        Blueprint::macro('publicId', function (string $column = 'public_id') {
            /** @var Blueprint $this */
            return $this->string($column)->unique();
        });

        Blueprint::macro('storeId', function (string $column = 'store_id') {
            /** @var Blueprint $this */
            return $this->unsignedBigInteger($column)->nullable()->index();
        });

        Blueprint::macro('money', function (string $name) {
            /** @var Blueprint $this */
            $this->bigInteger("{$name}_minor")->default(0);

            return $this->char("{$name}_currency", 3)->nullable();
        });
    }
}
