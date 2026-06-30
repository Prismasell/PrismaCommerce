<?php

namespace Modules\Currency\Contracts;

use Modules\Currency\Data\Currency;

interface CurrencyRegistryContract
{
    public function get(string $code): ?Currency;

    public function has(string $code): bool;

    public function isEnabled(string $code): bool;

    public function default(): Currency;

    /**
     * @return array<string, Currency>
     */
    public function all(): array;

    /**
     * @return array<string, Currency>
     */
    public function enabled(): array;
}
