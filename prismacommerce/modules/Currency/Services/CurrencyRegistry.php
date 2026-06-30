<?php

namespace Modules\Currency\Services;

use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Data\Currency;
use RuntimeException;

class CurrencyRegistry implements CurrencyRegistryContract
{
    public function get(string $code): ?Currency
    {
        $code = strtoupper($code);
        $definition = config("prisma-currencies.definitions.{$code}");

        if (! is_array($definition)) {
            return null;
        }

        return new Currency(
            code: $code,
            name: (string) ($definition['name'] ?? $code),
            minorUnitDigits: (int) ($definition['digits'] ?? 2),
            symbol: (string) ($definition['symbol'] ?? $code),
        );
    }

    public function has(string $code): bool
    {
        return $this->get($code) !== null;
    }

    public function isEnabled(string $code): bool
    {
        return in_array(strtoupper($code), array_map('strtoupper', (array) config('prisma-currencies.enabled', [])), true)
            && $this->has($code);
    }

    public function default(): Currency
    {
        $code = (string) config('prisma-currencies.default', 'USD');

        return $this->get($code)
            ?? throw new RuntimeException("Default currency [{$code}] is not defined.");
    }

    public function all(): array
    {
        $currencies = [];

        foreach (array_keys((array) config('prisma-currencies.definitions', [])) as $code) {
            $currencies[$code] = $this->get($code);
        }

        return $currencies;
    }

    public function enabled(): array
    {
        $currencies = [];

        foreach ((array) config('prisma-currencies.enabled', []) as $code) {
            if ($currency = $this->get($code)) {
                $currencies[$currency->code] = $currency;
            }
        }

        return $currencies;
    }
}
