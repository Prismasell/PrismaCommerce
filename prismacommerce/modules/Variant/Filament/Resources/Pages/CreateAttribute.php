<?php

namespace Modules\Variant\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Variant\Filament\Resources\AttributeResource;

class CreateAttribute extends CreateRecord
{
    protected static string $resource = AttributeResource::class;
}
