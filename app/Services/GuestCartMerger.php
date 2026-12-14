<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class GuestCartMerger
{
    public function merge(string $guestSessionId, int $userId): void
    {
        DB::transaction(function () use ($guestSessionId, $userId) {

            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $guestSessionId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (! $guestCart) {
                return;
            }

            $customerCart = Cart::query()
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (! $customerCart) {
                $customerCart = Cart::create([
                    'user_id' => $userId,
                    'session_id' => null,
                    'status' => 'active',
                ]);
            }

            $guestItems = $guestCart->items()
                ->with('product')
                ->get();

            foreach ($guestItems as $guestItem) {
                $product = $guestItem->product;

                if (
                    ! $product ||
                    ! $product->is_active ||
                    $product->stock < 1
                ) {
                    continue;
                }

                $customerItem = $customerCart->items()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                $existingQuantity = $customerItem
                    ? (int) $customerItem->quantity
                    : 0;

                $mergedQuantity = min(
                    (int) $product->stock,
                    $existingQuantity + (int) $guestItem->quantity
                );

                if ($customerItem) {
                    $customerItem->update([
                        'quantity' => $mergedQuantity,
                    ]);
                } else {
                    $customerCart->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $mergedQuantity,
                        'unit_price' => $product->discount_price
                            ?? $product->price,
                    ]);
                }
            }

            $guestCart->update([
                'status' => 'completed',
            ]);
        });
    }
}
