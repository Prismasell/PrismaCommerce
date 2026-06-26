<?php

namespace Modules\Settings\Support;

/**
 * Heuristics that keep secrets out of the settings store. Settings are meant for
 * non-sensitive, exportable configuration; credentials belong in environment
 * variables.
 */
class SecretGuard
{
    /**
     * Keys that name a credential rather than a configuration value.
     */
    public static function isSecretLikeKey(string $key): bool
    {
        return (bool) preg_match(
            '/(password|secret|api[_-]?key|access[_-]?key|private[_-]?key|token|credential)/i',
            $key,
        );
    }

    /**
     * Values that look like credential material or environment references.
     */
    public static function looksLikeSecret(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        $patterns = [
            '/-----BEGIN [A-Z ]*PRIVATE KEY-----/',   // PEM private keys
            '/\b(sk|pk|rk)_(live|test)_[A-Za-z0-9]{16,}\b/', // Stripe-style keys
            '/\bAKIA[0-9A-Z]{16}\b/',                  // AWS access key id
            '/^\$\{?[A-Z0-9_]+\}?$/',                  // ${ENV_VAR} references
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }

        return false;
    }
}
