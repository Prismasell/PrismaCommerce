<?php

namespace Modules\Commerce\Contracts;

/**
 * Coupon and automatic discount evaluation: eligibility, stacking, usage limits,
 * and applied-discount snapshots. Implemented by the Discount/Coupon module.
 */
interface DiscountContract
{
    /**
     * @param  array<string, mixed>  $cartSnapshot
     * @return array<string, mixed> Validation result (e.g. ['valid' => bool, 'reason' => null]).
     */
    public function validateCoupon(string $code, array $cartSnapshot): array;

    /**
     * Resolve all applicable discounts for a cart snapshot.
     *
     * @param  array<string, mixed>  $cartSnapshot
     * @return array<int, array<string, mixed>> Applied discount snapshots.
     */
    public function apply(array $cartSnapshot): array;
}
