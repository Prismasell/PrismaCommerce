<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\InventoryContract;
use Modules\Commerce\Contracts\PricingContract;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PriceResult;
use Modules\Commerce\Support\Sku;
use Tests\TestCase;

class CatalogPricingInventoryContractsTest extends TestCase
{
    public function test_price_result_reports_sale_state(): void
    {
        $regular = new PriceResult(Money::of(2000, 'USD'), Money::of(2000, 'USD'));
        $discounted = new PriceResult(Money::of(2000, 'USD'), Money::of(1500, 'USD'), Money::of(1500, 'USD'));

        $this->assertFalse($regular->onSale());
        $this->assertTrue($discounted->onSale());
        $this->assertSame(1500, $discounted->toArray()['sale_minor']);
    }

    public function test_contracts_are_implementable(): void
    {
        $catalog = new class implements ProductCatalogContract
        {
            public function findProduct(string $productId): ?array
            {
                return $productId === 'prod_1' ? ['id' => 'prod_1'] : null;
            }

            public function findVariant(string $variantId): ?array
            {
                return null;
            }

            public function listProducts(array $filters = []): array
            {
                return [];
            }

            public function categories(): array
            {
                return [];
            }

            public function brands(): array
            {
                return [];
            }
        };

        $pricing = new class implements PricingContract
        {
            public function resolve(string $variantId, ?string $customerId = null, ?string $currency = null): PriceResult
            {
                return new PriceResult(Money::of(999, $currency ?? 'USD'), Money::of(999, $currency ?? 'USD'));
            }
        };

        $inventory = new class implements InventoryContract
        {
            public function available(Sku $sku, int $quantity = 1): bool
            {
                return true;
            }

            public function availableQuantity(Sku $sku): int
            {
                return 10;
            }

            public function isTracked(Sku $sku): bool
            {
                return true;
            }

            public function reserve(Sku $sku, int $quantity, string $reference): string
            {
                return 'res_1';
            }

            public function release(string $reservationId): void {}

            public function commit(string $reservationId): void {}
        };

        $this->assertSame('prod_1', $catalog->findProduct('prod_1')['id']);
        $this->assertSame(999, $pricing->resolve('var_1')->final->minorUnits);
        $this->assertTrue($inventory->available(new Sku('ABC-1')));
        $this->assertSame('res_1', $inventory->reserve(new Sku('ABC-1'), 1, 'cart_1'));
    }
}
