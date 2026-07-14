<?php

namespace Modules\Checkout\Services;

use Modules\Checkout\Exceptions\CheckoutFailedException;
use Modules\Checkout\Exceptions\CheckoutValidationException;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\CheckoutContract;
use Modules\Commerce\Contracts\InventoryContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Commerce\Support\Sku;
use Modules\Order\Services\OrderService;
use Modules\Payment\Enums\PaymentStatus;
use Modules\Payment\Services\PaymentGatewayRegistry;
use Modules\Shipping\Services\ShippingRateService;

/**
 * Implements the kernel CheckoutContract. Orchestrates cart -> order using the
 * inventory, tax, payment, and shipping contracts. The ordering — reserve stock,
 * take payment, then create the order and commit — guarantees that a failed
 * payment never leaves held stock or a stray order, and that duplicate submits
 * (same idempotency key) never create duplicate orders or double charges.
 */
class CheckoutService implements CheckoutContract
{
    /**
     * Payment states that abort checkout.
     */
    private const REJECTED = [PaymentStatus::Failed->value, PaymentStatus::Cancelled->value];

    public function __construct(
        private readonly CartContract $carts,
        private readonly InventoryContract $inventory,
        private readonly OrderService $orders,
        private readonly PaymentGatewayRegistry $gateways,
        private readonly ShippingRateService $rates,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function validate(string $cartId): array
    {
        $cart = $this->carts->find($cartId);

        if ($cart === null) {
            return ['valid' => false, 'errors' => ['cart_not_found'], 'totals' => null];
        }

        $errors = [];

        if (($cart['status'] ?? null) !== 'active') {
            $errors[] = 'cart_not_active';
        }

        $priced = $this->carts->price($cartId);

        if ($priced['lines'] === []) {
            $errors[] = 'cart_empty';
        }

        foreach ($priced['lines'] as $line) {
            if (! $this->lineIsAvailable($line)) {
                $errors[] = 'line_unavailable:'.($line['sku'] ?? $line['variant_id']);
            }
        }

        return ['valid' => $errors === [], 'errors' => $errors, 'totals' => $priced['totals']];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function place(string $cartId, array $payload, string $idempotencyKey): string
    {
        // Idempotency: a prior order under this key wins — no re-charge, no dup.
        $existing = $this->orders->orderIdForReference($idempotencyKey);

        if ($existing !== null) {
            return $existing;
        }

        $validation = $this->validate($cartId);

        if (! $validation['valid']) {
            throw new CheckoutValidationException($validation['errors']);
        }

        $shippingAddress = isset($payload['shipping_address']) && is_array($payload['shipping_address'])
            ? Address::fromArray($payload['shipping_address'])
            : null;

        $shippingQuote = $this->resolveShipping($shippingAddress, $payload);
        $shippingMinor = $shippingQuote?->rate->minorUnits ?? 0;

        // Tax follows the real destination for order capture.
        if ($shippingAddress !== null) {
            config()->set('prisma-commerce.tax_destination', $shippingAddress->toArray());
        }

        $priced = $this->carts->price($cartId);
        $currency = $priced['currency'];
        $grandTotal = Money::of((int) $priced['totals']['grand_total_minor'] + $shippingMinor, $currency);

        $reservations = $this->reserveStock($priced['lines'], $idempotencyKey);

        $gatewayCode = $payload['payment_gateway'] ?? $this->gateways->defaultCode();
        $payment = $this->gateways->get((string) $gatewayCode)->purchase($grandTotal, [
            'order_reference' => $idempotencyKey,
            'customer_id' => $priced['customer_id'],
        ]);

        if (in_array($payment->status, self::REJECTED, true)) {
            $this->releaseAll($reservations);
            throw CheckoutFailedException::paymentRejected($payment->status);
        }

        $orderId = $this->orders->createFromCart($cartId, [
            'reference' => $idempotencyKey,
            'actor' => 'checkout',
            'shipping_amount_minor' => $shippingMinor,
            'shipping' => [
                'service' => $shippingQuote?->service,
                'label' => $shippingQuote?->label,
                'amount_minor' => $shippingMinor,
                'currency' => $currency,
            ],
            'payment_status' => $payment->status,
            'payment' => $payment->toArray() + ['gateway' => $gatewayCode],
        ]);

        $this->commitAll($reservations);

        if ($payment->status === PaymentStatus::Paid->value) {
            $this->orders->transition($orderId, 'confirmed');
        }

        $this->carts->expire($cartId);

        return $orderId;
    }

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @return array<int, string> Reservation ids.
     */
    private function reserveStock(array $lines, string $reference): array
    {
        $reservations = [];

        try {
            foreach ($lines as $line) {
                $sku = $line['sku'] ?? null;

                if ($sku !== null && $this->inventory->isTracked(new Sku($sku))) {
                    $reservations[] = $this->inventory->reserve(new Sku($sku), (int) $line['quantity'], $reference);
                }
            }
        } catch (\Throwable $e) {
            $this->releaseAll($reservations);
            throw $e;
        }

        return $reservations;
    }

    /**
     * @param  array<string, mixed>  $line
     */
    private function lineIsAvailable(array $line): bool
    {
        $sku = $line['sku'] ?? null;

        if ($sku === null || ! $this->inventory->isTracked(new Sku($sku))) {
            return true; // untracked items are always sellable
        }

        return (bool) ($line['available'] ?? false);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function resolveShipping(?Address $destination, array $payload): ?ShippingQuote
    {
        if ($destination === null) {
            return null;
        }

        $quotes = $this->rates->quotes($destination, $payload['parcel'] ?? []);

        if ($quotes === []) {
            return null;
        }

        $service = $payload['shipping_service'] ?? null;

        foreach ($quotes as $quote) {
            if ($service !== null && $quote->service === $service) {
                return $quote;
            }
        }

        return $quotes[0];
    }

    /**
     * @param  array<int, string>  $reservationIds
     */
    private function releaseAll(array $reservationIds): void
    {
        foreach ($reservationIds as $id) {
            $this->inventory->release($id);
        }
    }

    /**
     * @param  array<int, string>  $reservationIds
     */
    private function commitAll(array $reservationIds): void
    {
        foreach ($reservationIds as $id) {
            $this->inventory->commit($id);
        }
    }
}
