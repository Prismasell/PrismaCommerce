<?php

namespace Modules\Cart\Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Cart\Enums\CartStatus;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Tests\TestCase;

class CartModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_gets_a_prefixed_public_id_and_defaults_to_active(): void
    {
        $cart = Cart::query()->create(['currency' => 'USD']);

        $this->assertStringStartsWith('cart_', $cart->public_id);
        $this->assertSame(CartStatus::Active, $cart->fresh()->status);
        $this->assertTrue($cart->isActive());
        $this->assertNull($cart->customer_id);
    }

    public function test_cart_has_items_and_item_gets_a_prefixed_public_id(): void
    {
        $cart = Cart::query()->create(['currency' => 'USD']);
        $item = $cart->items()->create(['variant_id' => 'var_abc', 'quantity' => 2]);

        $this->assertStringStartsWith('citm_', $item->public_id);
        $this->assertTrue($cart->items()->whereKey($item->getKey())->exists());
        $this->assertSame($cart->id, $item->cart->id);
    }

    public function test_a_variant_is_unique_per_cart(): void
    {
        $cart = Cart::query()->create(['currency' => 'USD']);
        $cart->items()->create(['variant_id' => 'var_abc', 'quantity' => 1]);

        $this->expectException(QueryException::class);
        CartItem::query()->create(['cart_id' => $cart->id, 'variant_id' => 'var_abc', 'quantity' => 1]);
    }
}
