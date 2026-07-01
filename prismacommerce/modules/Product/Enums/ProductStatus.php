<?php

namespace Modules\Product\Enums;

enum ProductStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Archived = 'archived';

    public function isVisible(): bool
    {
        return $this === self::Active;
    }
}
