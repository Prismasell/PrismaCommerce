<?php

namespace Modules\Cart\Enums;

/**
 * Lifecycle of a cart: active while a shopper is building it, converted once it
 * becomes an order (M1B-13/M1B-15), or expired when abandoned.
 */
enum CartStatus: string
{
    case Active = 'active';
    case Converted = 'converted';
    case Expired = 'expired';
}
