<?php

namespace Modules\Store\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Store\Models\Store;

class DefaultStoreSeeder extends Seeder
{
    /**
     * Idempotently ensure exactly one default store exists.
     */
    public function run(): void
    {
        if (Store::query()->default()->exists()) {
            return;
        }

        Store::query()->create([
            'name' => 'Prisma Commerce',
            'slug' => 'default',
            'currency' => (string) config('prisma-commerce.default_currency', 'USD'),
            'locale' => (string) config('app.locale', 'en'),
            'timezone' => (string) config('app.timezone', 'UTC'),
            'is_default' => true,
            'is_active' => true,
        ]);
    }
}
