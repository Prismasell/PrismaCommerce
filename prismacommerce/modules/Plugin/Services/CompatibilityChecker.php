<?php

namespace Modules\Plugin\Services;

use Modules\Plugin\Data\PluginManifest;

/**
 * Checks whether a plugin is compatible with the running platform version, based
 * on its `requires.prisma-commerce` constraint. Supports the common comparison
 * operators (>=, >, <=, <, =); a bare version is treated as a minimum.
 */
class CompatibilityChecker
{
    public function __construct(
        private readonly string $platformVersion,
    ) {}

    public function isCompatible(PluginManifest $manifest): bool
    {
        return $this->satisfies($manifest->requires['prisma-commerce'] ?? null);
    }

    public function satisfies(?string $constraint): bool
    {
        $constraint = $constraint !== null ? trim($constraint) : null;

        if ($constraint === null || $constraint === '' || $constraint === '*') {
            return true;
        }

        if (! preg_match('/^(>=|<=|>|<|=)?\s*([0-9][0-9.]*)$/', $constraint, $matches)) {
            return false;
        }

        $operator = $matches[1] !== '' ? $matches[1] : '>=';

        return version_compare($this->platformVersion, $matches[2], $operator);
    }
}
