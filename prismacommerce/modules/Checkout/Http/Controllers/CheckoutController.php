<?php

namespace Modules\Checkout\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Checkout\Exceptions\CheckoutFailedException;
use Modules\Checkout\Exceptions\CheckoutValidationException;
use Modules\Commerce\Contracts\CheckoutContract;
use Modules\Commerce\Contracts\OrderContract;

/**
 * Headless checkout endpoints for a cart. `place` uses the Idempotency-Key header
 * as the checkout idempotency key so repeated submissions return the same order
 * without re-charging (belt-and-braces with the api.idempotent middleware).
 */
class CheckoutController
{
    public function validate(string $cartId, CheckoutContract $checkout): JsonResponse
    {
        $result = $checkout->validate($cartId);

        return ApiResponse::success($result, status: $result['valid'] ? 200 : 422);
    }

    public function place(string $cartId, Request $request, CheckoutContract $checkout, OrderContract $orders): JsonResponse
    {
        $payload = $request->validate([
            'customer_id' => ['nullable', 'string'],
            'shipping_address' => ['nullable', 'array'],
            'shipping_service' => ['nullable', 'string'],
            'payment_gateway' => ['nullable', 'string'],
        ]) + $request->only('parcel');

        $idempotencyKey = (string) ($request->header('Idempotency-Key') ?: Str::uuid());

        try {
            $orderId = $checkout->place($cartId, $payload, $idempotencyKey);
        } catch (CheckoutValidationException $e) {
            return ApiResponse::error('Cart is not ready for checkout.', $e->errors, 422);
        } catch (CheckoutFailedException $e) {
            return ApiResponse::error($e->getMessage(), null, 402);
        }

        return ApiResponse::success($orders->find($orderId), 'Order placed.', status: 201);
    }
}
