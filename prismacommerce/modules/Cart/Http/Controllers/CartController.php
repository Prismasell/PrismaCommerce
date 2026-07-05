<?php

namespace Modules\Cart\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Cart\Exceptions\CartNotFoundException;
use Modules\Cart\Exceptions\VariantNotPurchasableException;
use Modules\Commerce\Contracts\CartContract;

/**
 * Headless storefront cart endpoints. Carts are addressed by public id (no
 * sessions); mutating routes carry the api.idempotent middleware so repeated
 * submissions with the same Idempotency-Key are safe.
 */
class CartController
{
    public function store(Request $request, CartContract $carts): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'string'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        $cartId = $carts->create($data['customer_id'] ?? null, $data['currency'] ?? null);

        return ApiResponse::success($carts->find($cartId), 'Cart created.', status: 201);
    }

    public function show(string $cartId, CartContract $carts): JsonResponse
    {
        $cart = $carts->find($cartId);

        return $cart === null
            ? ApiResponse::error('Cart not found.', null, 404)
            : ApiResponse::success($cart);
    }

    public function price(string $cartId, CartContract $carts): JsonResponse
    {
        try {
            return ApiResponse::success($carts->price($cartId));
        } catch (CartNotFoundException) {
            return ApiResponse::error('Cart not found.', null, 404);
        }
    }

    public function addItem(string $cartId, Request $request, CartContract $carts): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $carts->addItem($cartId, $data['variant_id'], $data['quantity']);
        } catch (CartNotFoundException) {
            return ApiResponse::error('Cart not found.', null, 404);
        } catch (VariantNotPurchasableException $e) {
            return ApiResponse::error($e->getMessage(), null, 422);
        }

        return ApiResponse::success($carts->price($cartId), 'Item added.');
    }

    public function updateItem(string $cartId, string $itemId, Request $request, CartContract $carts): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $carts->updateItem($cartId, $itemId, $data['quantity']);
        } catch (CartNotFoundException) {
            return ApiResponse::error('Cart or item not found.', null, 404);
        }

        return ApiResponse::success($carts->price($cartId), 'Item updated.');
    }

    public function removeItem(string $cartId, string $itemId, CartContract $carts): JsonResponse
    {
        try {
            $carts->removeItem($cartId, $itemId);
        } catch (CartNotFoundException) {
            return ApiResponse::error('Cart or item not found.', null, 404);
        }

        return ApiResponse::success($carts->price($cartId), 'Item removed.');
    }
}
