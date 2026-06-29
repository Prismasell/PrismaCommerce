<?php

namespace Modules\Commerce\Tests\Unit;

use InvalidArgumentException;
use Modules\Commerce\Contracts\CommerceEventContract;
use Modules\Commerce\Support\EventName;
use Tests\TestCase;

class EventNameTest extends TestCase
{
    public function test_it_builds_prefixed_dotted_event_names(): void
    {
        $this->assertSame('commerce.order.created', EventName::make('order', 'created'));
        $this->assertSame('commerce.cart.item.added', EventName::make('cart', 'item', 'added'));
    }

    public function test_it_respects_a_configured_prefix(): void
    {
        config()->set('prisma-commerce.event_prefix', 'shop');

        $this->assertSame('shop.order.paid', EventName::make('order', 'paid'));
    }

    public function test_it_rejects_empty_or_malformed_segments(): void
    {
        $this->expectException(InvalidArgumentException::class);
        EventName::make('Order', 'Created');
    }

    public function test_commerce_event_contract_shape(): void
    {
        $event = new class implements CommerceEventContract
        {
            public function name(): string
            {
                return EventName::make('order', 'created');
            }

            public function payload(): array
            {
                return ['order_id' => 1];
            }
        };

        $this->assertSame('commerce.order.created', $event->name());
        $this->assertSame(['order_id' => 1], $event->payload());
    }
}
