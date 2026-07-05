<?php

namespace Modules\Cart\Services;

use Modules\Cart\Enums\CartStatus;
use Modules\Cart\Exceptions\CartNotFoundException;
use Modules\Cart\Exceptions\VariantNotPurchasableException;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\InventoryContract;
use Modules\Commerce\Contracts\PricingContract;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Commerce\Contracts\TaxProviderContract;
use Modules\Commerce\Exceptions\CommerceException;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\Sku;
use Modules\Currency\Services\StoreCurrency;

/**
 * Implements the kernel CartContract. Carts are headless (addressed by public id,
 * no sessions). Mutations validate variants through the catalog contract; the
 * price() snapshot resolves fresh unit prices (PricingContract), per-line
 * availability (InventoryContract), and tax (TaxProviderContract) so the cart
 * always reflects current pricing until checkout captures an order snapshot.
 */
class CartService implements CartContract
{
    public function __construct(
        private readonly ProductCatalogContract $catalog,
        private readonly PricingContract $pricing,
        private readonly TaxProviderContract $tax,
        private readonly InventoryContract $inventory,
    ) {}

    public function create(?string $customerId = null, ?string $currency = null): string
    {
        return Cart::query()->create([
            'customer_id' => $customerId,
            'currency' => $this->resolveCurrency($currency),
            'status' => CartStatus::Active,
        ])->public_id;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $cartId): ?array
    {
        $cart = $this->cart($cartId);

        return $cart === null ? null : $this->toReadModel($cart);
    }

    public function addItem(string $cartId, string $variantId, int $quantity): void
    {
        $this->assertPositive($quantity);
        $cart = $this->activeCartOrFail($cartId);

        $variant = $this->catalog->findVariant($variantId);

        if ($variant === null) {
            throw VariantNotPurchasableException::for($variantId);
        }

        // Canonicalize on the variant's public id so re-adds merge regardless of
        // whether the caller passed a SKU or a public id.
        $canonicalId = (string) ($variant['id'] ?? $variantId);

        $item = $cart->items()->where('variant_id', $canonicalId)->first();

        if ($item !== null) {
            $item->increment('quantity', $quantity);

            return;
        }

        $cart->items()->create(['variant_id' => $canonicalId, 'quantity' => $quantity]);
    }

    public function updateItem(string $cartId, string $itemId, int $quantity): void
    {
        $cart = $this->activeCartOrFail($cartId);
        $item = $this->itemOrFail($cart, $itemId);

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem(string $cartId, string $itemId): void
    {
        $cart = $this->activeCartOrFail($cartId);
        $this->itemOrFail($cart, $itemId)->delete();
    }

    /**
     * @return array<string, mixed>
     */
    public function price(string $cartId): array
    {
        $cart = $this->activeCartOrFail($cartId);
        $currency = $cart->currency;

        $lines = [];
        $taxableLines = [];
        $subtotal = Money::zero($currency);

        foreach ($cart->items()->orderBy('id')->get() as $item) {
            $variant = $this->catalog->findVariant($item->variant_id);
            $sku = $variant['sku'] ?? null;

            $unit = $this->unitPrice($item->variant_id, $cart->customer_id, $currency);
            $lineSubtotal = $unit->multiply($item->quantity);
            $subtotal = $subtotal->add($lineSubtotal);

            $available = $sku !== null && $this->inventory->available(new Sku($sku), $item->quantity);

            $lines[] = [
                'item_id' => $item->public_id,
                'variant_id' => $item->variant_id,
                'sku' => $sku,
                'quantity' => $item->quantity,
                'unit_price_minor' => $unit->minorUnits,
                'line_subtotal_minor' => $lineSubtotal->minorUnits,
                'currency' => $currency,
                'available' => $available,
            ];

            $taxableLines[] = [
                'taxable_minor' => $lineSubtotal->minorUnits,
                'currency' => $currency,
                'tax_class' => 'standard',
            ];
        }

        $taxTotal = $this->taxTotal($taxableLines, $currency);
        $grandTotal = $subtotal->add($taxTotal);

        return [
            'cart_id' => $cart->public_id,
            'currency' => $currency,
            'customer_id' => $cart->customer_id,
            'lines' => $lines,
            'totals' => [
                'subtotal_minor' => $subtotal->minorUnits,
                'tax_minor' => $taxTotal->minorUnits,
                'grand_total_minor' => $grandTotal->minorUnits,
                'currency' => $currency,
            ],
        ];
    }

    public function expire(string $cartId): void
    {
        $this->cart($cartId)?->update(['status' => CartStatus::Expired]);
    }

    /**
     * Resolve the fresh unit price for a variant, falling back to zero when no
     * price is configured so the snapshot never fails.
     */
    private function unitPrice(string $variantId, ?string $customerId, string $currency): Money
    {
        try {
            return $this->pricing->resolve($variantId, $customerId, $currency)->final;
        } catch (CommerceException) {
            return Money::zero($currency);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $taxableLines
     */
    private function taxTotal(array $taxableLines, string $currency): Money
    {
        $destination = $this->taxDestination();

        if ($destination === null || $taxableLines === []) {
            return Money::zero($currency);
        }

        $total = Money::zero($currency);

        foreach ($this->tax->cartTax($taxableLines, $destination) as $taxAmount) {
            $total = $total->add($taxAmount->amount);
        }

        return $total;
    }

    private function taxDestination(): ?Address
    {
        $destination = config('prisma-commerce.tax_destination');

        return is_array($destination) ? Address::fromArray($destination) : null;
    }

    private function resolveCurrency(?string $currency): string
    {
        if ($currency !== null && $currency !== '') {
            return strtoupper($currency);
        }

        return app(StoreCurrency::class)->current()->code;
    }

    private function cart(string $cartId): ?Cart
    {
        return Cart::query()->where('public_id', $cartId)->first();
    }

    private function activeCartOrFail(string $cartId): Cart
    {
        $cart = $this->cart($cartId);

        if ($cart === null || ! $cart->isActive()) {
            throw CartNotFoundException::for($cartId);
        }

        return $cart;
    }

    private function itemOrFail(Cart $cart, string $itemId): CartItem
    {
        $item = $cart->items()->where('public_id', $itemId)->first();

        if ($item === null) {
            throw CartNotFoundException::for($itemId);
        }

        return $item;
    }

    /**
     * @return array<string, mixed>
     */
    private function toReadModel(Cart $cart): array
    {
        return [
            'id' => $cart->public_id,
            'customer_id' => $cart->customer_id,
            'currency' => $cart->currency,
            'status' => $cart->status->value,
            'items' => $cart->items()->orderBy('id')->get()->map(fn (CartItem $item): array => [
                'id' => $item->public_id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
            ])->all(),
        ];
    }

    private function assertPositive(int $quantity): void
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantity must be a positive integer.');
        }
    }
}
