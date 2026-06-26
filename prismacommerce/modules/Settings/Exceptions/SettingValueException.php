<?php

namespace Modules\Settings\Exceptions;

use InvalidArgumentException;

class SettingValueException extends InvalidArgumentException
{
    public static function unknownKey(string $key): self
    {
        return new self("Setting [{$key}] is not registered. Only registered settings can be read or written.");
    }

    public static function invalidValue(string $key, string $type): self
    {
        return new self("The value for setting [{$key}] is not valid for type [{$type}].");
    }

    public static function secretLikeValue(string $key): self
    {
        return new self("The value for setting [{$key}] looks like a secret and was rejected. Store secrets in environment variables, not settings.");
    }
}
