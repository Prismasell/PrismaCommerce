<?php

namespace Modules\Variant\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Variant\Filament\Resources\VariantResource;

class CreateVariant extends CreateRecord
{
    protected static string $resource = VariantResource::class;
}
