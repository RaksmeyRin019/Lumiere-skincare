<?php

namespace App\Services;

use App\Models\Wishlist;

interface WishlistServiceInterface
{
    public function getWishlist(int $userId): Wishlist;

    public function addProduct(int $userId, int $productId): Wishlist;

    public function removeItem(int $userId, int $itemId): bool;

    public function clearWishlist(int $userId): Wishlist;
}
