<?php

namespace Modules\Shipping\Services;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Shipping\Exceptions\UnknownShippingProviderException;

/**
 * Registry of shipping providers keyed by code. This is the `shipping.providers`
 * extension point: plugins register a ShippingProviderContract (instance or
 * container-resolvable class) by code without editing core. Registrations are
 * mirrored into the shared ExtensionRegistry for global discoverability.
 */
class ShippingProviderRegistry
{
    /**
     * @var array<string, ShippingProviderContract|class-string<ShippingProviderContract>>
     */
    private array $providers = [];

    private ?string $default = null;

    public function __construct(
        private readonly ExtensionRegistryContract $extensions,
    ) {}

    /**
     * @param  ShippingProviderContract|class-string<ShippingProviderContract>  $provider
     */
    public function register(string $code, ShippingProviderContract|string $provider, bool $default = false): void
    {
        $this->providers[$code] = $provider;
        $this->extensions->register('shipping.providers', $code);

        if ($default || $this->default === null) {
            $this->default = $code;
        }
    }

    public function has(string $code): bool
    {
        return isset($this->providers[$code]);
    }

    public function get(string $code): ShippingProviderContract
    {
        $provider = $this->providers[$code] ?? throw UnknownShippingProviderException::for($code);

        return is_string($provider) ? app($provider) : $provider;
    }

    public function default(): ShippingProviderContract
    {
        return $this->get($this->default ?? throw UnknownShippingProviderException::for('(none registered)'));
    }

    public function defaultCode(): ?string
    {
        return $this->default;
    }

    /**
     * @return array<int, string>
     */
    public function codes(): array
    {
        return array_keys($this->providers);
    }

    /**
     * @return array<int, ShippingProviderContract>
     */
    public function all(): array
    {
        return array_map(fn (string $code): ShippingProviderContract => $this->get($code), $this->codes());
    }
}
