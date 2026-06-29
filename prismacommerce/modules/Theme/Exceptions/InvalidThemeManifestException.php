<?php

namespace Modules\Theme\Exceptions;

use InvalidArgumentException;

class InvalidThemeManifestException extends InvalidArgumentException
{
    public static function missingField(string $themePath, string $field): self
    {
        return new self("Theme manifest at [{$themePath}] is missing required field [{$field}].");
    }

    public static function invalidJson(string $manifestPath): self
    {
        return new self("Theme manifest [{$manifestPath}] contains invalid JSON.");
    }

    public static function invalidSlug(string $themePath, string $slug): self
    {
        return new self("Theme manifest at [{$themePath}] has invalid slug [{$slug}]. Use lowercase letters, numbers, and hyphens only.");
    }

    public static function invalidStatus(string $themePath, string $status, array $allowed): self
    {
        return new self("Theme manifest at [{$themePath}] has invalid status [{$status}]. Allowed: ".implode(', ', $allowed).'.');
    }

    public static function invalidTrustLevel(string $themePath, string $trustLevel, array $allowed): self
    {
        return new self("Theme manifest at [{$themePath}] has invalid trust level [{$trustLevel}]. Allowed: ".implode(', ', $allowed).'.');
    }

    public static function forbiddenCapability(string $themePath, string $capability, array $allowed): self
    {
        return new self("Theme manifest at [{$themePath}] declares forbidden capability [{$capability}]. Themes may not register APIs, permissions, migrations, or routes. Allowed: ".implode(', ', $allowed).'.');
    }

    public static function invalidStructure(string $themePath, string $section): self
    {
        return new self("Theme manifest at [{$themePath}] has an invalid [{$section}] definition. It must be a list of names.");
    }
}
