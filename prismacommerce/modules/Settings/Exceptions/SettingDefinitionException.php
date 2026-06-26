<?php

namespace Modules\Settings\Exceptions;

use InvalidArgumentException;

class SettingDefinitionException extends InvalidArgumentException
{
    public static function duplicateKey(string $key): self
    {
        return new self("A setting with key [{$key}] is already registered.");
    }

    public static function secretLikeKey(string $key): self
    {
        return new self("Setting key [{$key}] looks like a secret. Secrets must not be stored as settings; use environment variables instead.");
    }

    public static function unknownType(string $key, string $type): self
    {
        return new self("Setting [{$key}] declares unknown type [{$type}].");
    }
}
