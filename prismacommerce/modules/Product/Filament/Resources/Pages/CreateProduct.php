<?php

namespace Modules\Product\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Product\Filament\Resources\ProductResource;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;
}
