<?php

namespace Modules\Product\Enums;

enum ProductType: string
{
    case Simple = 'simple';
    case Variable = 'variable';
    case Digital = 'digital';
    case Downloadable = 'downloadable';
}
