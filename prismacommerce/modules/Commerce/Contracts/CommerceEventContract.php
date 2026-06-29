<?php

namespace Modules\Commerce\Contracts;

/**
 * Contract for commerce domain events. Concrete events are defined by their
 * modules; the kernel only standardizes the shape (a stable name and a payload).
 */
interface CommerceEventContract
{
    /**
     * The dotted event name, e.g. commerce.order.created.
     */
    public function name(): string;

    /**
     * @return array<string, mixed>
     */
    public function payload(): array;
}
