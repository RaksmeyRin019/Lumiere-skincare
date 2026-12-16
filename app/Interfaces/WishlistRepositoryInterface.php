<?php

namespace App\Interfaces;

use App\Models\Wishlist;

interface WishlistRepositoryInterface
{
    public function getWishlist(int $userId): Wishlist;

    public function addProduct(int $userId, int $productId): Wishlist;

    public function removeItem(int $userId, int $itemId): bool;

    public function clearWishlist(int $userId): Wishlist;
}
