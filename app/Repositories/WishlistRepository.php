<?php

namespace App\Repositories;

use App\Interfaces\WishlistRepositoryInterface;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\DB;

class WishlistRepository implements WishlistRepositoryInterface
{
    /**
     * Get customer's wishlist.
     */
    public function getWishlist(int $userId): Wishlist
    {
        $wishlist = Wishlist::firstOrCreate(
            ['user_id' => $userId],
            ['name' => 'My Wishlist']
        );

        return $wishlist->load([
            'items.product.category',
            'items.product.brand',
            'items.product.images',
        ]);
    }

    /**
     * Add product to wishlist.
     */
    public function addProduct(int $userId, int $productId): Wishlist
    {
        return DB::transaction(function () use ($userId, $productId) {

            $wishlist = Wishlist::firstOrCreate(
                ['user_id' => $userId],
                ['name' => 'My Wishlist']
            );

            $product = Product::query()
                ->where('is_active', true)
                ->findOrFail($productId);

            WishlistItem::firstOrCreate([
                'wishlist_id' => $wishlist->id,
                'product_id' => $product->id,
            ]);

            return $wishlist->load([
                'items.product.category',
                'items.product.brand',
                'items.product.images',
            ]);
        });
    }

    /**
     * Remove one product from wishlist.
     */
    public function removeItem(int $userId, int $itemId): bool
    {
        $wishlist = Wishlist::where('user_id', $userId)->first();

        if (!$wishlist) {
            return false;
        }

        $item = $wishlist->items()
            ->where('id', $itemId)
            ->first();

        if (!$item) {
            return false;
        }

        return (bool) $item->delete();
    }

    /**
     * Clear all wishlist items.
     */
    public function clearWishlist(int $userId): Wishlist
    {
        $wishlist = Wishlist::firstOrCreate(
            ['user_id' => $userId],
            ['name' => 'My Wishlist']
        );

        $wishlist->items()->delete();

        return $wishlist->load('items.product');
    }
}
