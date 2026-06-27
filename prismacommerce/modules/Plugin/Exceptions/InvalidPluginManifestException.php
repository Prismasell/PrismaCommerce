<?php

namespace Modules\Plugin\Exceptions;

use InvalidArgumentException;

class InvalidPluginManifestException extends InvalidArgumentException
{
    public static function missingField(string $pluginPath, string $field): self
    {
        return new self("Plugin manifest at [{$pluginPath}] is missing required field [{$field}].");
    }

    public static function invalidJson(string $manifestPath): self
    {
        return new self("Plugin manifest [{$manifestPath}] contains invalid JSON.");
    }

    public static function invalidSlug(string $pluginPath, string $slug): self
    {
        return new self("Plugin manifest at [{$pluginPath}] has invalid slug [{$slug}]. Use lowercase letters, numbers, and hyphens only.");
    }

    public static function invalidStatus(string $pluginPath, string $status, array $allowed): self
    {
        return new self("Plugin manifest at [{$pluginPath}] has invalid status [{$status}]. Allowed: ".implode(', ', $allowed).'.');
    }

    public static function invalidTrustLevel(string $pluginPath, string $trustLevel, array $allowed): self
    {
        return new self("Plugin manifest at [{$pluginPath}] has invalid trust level [{$trustLevel}]. Allowed: ".implode(', ', $allowed).'.');
    }

    public static function invalidCapability(string $pluginPath, string $capability, array $allowed): self
    {
        return new self("Plugin manifest at [{$pluginPath}] declares unknown capability [{$capability}]. Allowed: ".implode(', ', $allowed).'.');
    }
}
