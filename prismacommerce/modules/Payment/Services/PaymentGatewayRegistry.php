<?php

namespace Modules\Payment\Services;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Payment\Exceptions\UnknownPaymentGatewayException;

/**
 * Registry of payment gateways keyed by code. This is the `payment.gateways`
 * extension point: plugins register a PaymentGatewayContract (instance or
 * container-resolvable class) by code without editing core. Registrations are
 * mirrored into the shared ExtensionRegistry for global discoverability.
 */
class PaymentGatewayRegistry
{
    /**
     * @var array<string, PaymentGatewayContract|class-string<PaymentGatewayContract>>
     */
    private array $gateways = [];

    private ?string $default = null;

    public function __construct(
        private readonly ExtensionRegistryContract $extensions,
    ) {}

    /**
     * @param  PaymentGatewayContract|class-string<PaymentGatewayContract>  $gateway
     */
    public function register(string $code, PaymentGatewayContract|string $gateway, bool $default = false): void
    {
        $this->gateways[$code] = $gateway;
        $this->extensions->register('payment.gateways', $code);

        if ($default || $this->default === null) {
            $this->default = $code;
        }
    }

    public function has(string $code): bool
    {
        return isset($this->gateways[$code]);
    }

    public function get(string $code): PaymentGatewayContract
    {
        $gateway = $this->gateways[$code] ?? throw UnknownPaymentGatewayException::for($code);

        return is_string($gateway) ? app($gateway) : $gateway;
    }

    public function default(): PaymentGatewayContract
    {
        return $this->get($this->default ?? throw UnknownPaymentGatewayException::for('(none registered)'));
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
        return array_keys($this->gateways);
    }
}
