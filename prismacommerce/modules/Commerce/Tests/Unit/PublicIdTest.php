<?php

namespace Modules\Commerce\Tests\Unit;

use InvalidArgumentException;
use Modules\Commerce\Support\PublicId;
use Tests\TestCase;

class PublicIdTest extends TestCase
{
    public function test_it_generates_prefixed_ids(): void
    {
        $id = PublicId::generate('ord');

        $this->assertStringStartsWith('ord_', $id->value);
        $this->assertSame('ord', $id->prefix());
        $this->assertSame($id->value, (string) $id);
    }

    public function test_generated_ids_are_unique(): void
    {
        $this->assertNotSame(
            PublicId::generate('ord')->value,
            PublicId::generate('ord')->value,
        );
    }

    public function test_invalid_prefix_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PublicId::generate('Order');
    }

    public function test_invalid_value_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PublicId('not a public id');
    }
}
