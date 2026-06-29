<?php

namespace Modules\Theme\Exceptions;

use RuntimeException;

class CannotActivateThemeException extends RuntimeException
{
    public static function notFound(string $slug): self
    {
        return new self("Theme [{$slug}] is not installed.");
    }

    public static function disabled(string $slug): self
    {
        return new self("Theme [{$slug}] is disabled and cannot be activated.");
    }

    public static function incompatible(string $slug): self
    {
        return new self("Theme [{$slug}] is not compatible with this platform version.");
    }
}
