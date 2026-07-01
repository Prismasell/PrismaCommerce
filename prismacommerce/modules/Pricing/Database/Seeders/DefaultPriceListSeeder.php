<?php

namespace Modules\Pricing\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Pricing\Models\PriceList;

class DefaultPriceListSeeder extends Seeder
{
    public function run(): void
    {
        if (PriceList::query()->default()->exists()) {
            return;
        }

        PriceList::query()->create([
            'name' => 'Default',
            'slug' => 'default',
            'currency' => (string) config('prisma-commerce.default_currency', 'USD'),
            'is_default' => true,
        ]);
    }
}
