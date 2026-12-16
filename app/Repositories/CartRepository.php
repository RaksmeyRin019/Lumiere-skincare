<?php

namespace App\Repositories;

use App\Interfaces\CartRepositoryInterface;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CartRepository implements CartRepositoryInterface
{
    private function getOrCreateActiveCart(int $userId): Cart
    {
        return Cart::firstOrCreate(
            [
                'user_id' => $userId,
                'status' => 'active',
            ],
            [
                'session_id' => null,
            ]
        );
    }

    public function getCart(int $userId): Cart
    {
        $cart = $this->getOrCreateActiveCart($userId);

        return $cart->load([
            'items.product',
        ]);
    }

    public function addItem(
        int $userId,
        int $productId,
        int $quantity
    ): Cart {
        return DB::transaction(function () use (
            $userId,
            $productId,
            $quantity
        ) {
            $cart = $this->getOrCreateActiveCart($userId);

            $product = Product::query()
                ->where('is_active', true)
                ->findOrFail($productId);

            $item = $cart->items()
                ->where('product_id', $productId)
                ->first();

            if ($item) {
                $item->quantity += $quantity;
                $item->unit_price = $product->price;
                $item->save();
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
            }

            return $cart->load('items.product');
        });
    }

    public function updateItem(
        int $userId,
        int $itemId,
        int $quantity
    ): Cart {
        $cart = $this->getOrCreateActiveCart($userId);

        $item = $cart->items()
            ->whereKey($itemId)
            ->firstOrFail();

        $item->update([
            'quantity' => $quantity,
        ]);

        return $cart->load('items.product');
    }

    public function removeItem(int $userId, int $itemId): Cart
    {
        $cart = $this->getOrCreateActiveCart($userId);

        $cart->items()
            ->whereKey($itemId)
            ->firstOrFail()
            ->delete();

        return $cart->load('items.product');
    }

    public function clearCart(int $userId): Cart
    {
        $cart = $this->getOrCreateActiveCart($userId);

        $cart->items()->delete();

        return $cart->load('items.product');
    }
}
