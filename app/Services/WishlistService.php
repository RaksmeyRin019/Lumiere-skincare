<?php

namespace App\Services;

use App\Interfaces\WishlistRepositoryInterface;
use App\Models\Wishlist;

class WishlistService implements WishlistServiceInterface
{
    protected WishlistRepositoryInterface $wishlistRepository;

    public function __construct(
        WishlistRepositoryInterface $wishlistRepository
    ) {
        $this->wishlistRepository = $wishlistRepository;
    }

    public function getWishlist(int $userId): Wishlist
    {
        return $this->wishlistRepository->getWishlist($userId);
    }

    public function addProduct(int $userId, int $productId): Wishlist
    {
        return $this->wishlistRepository->addProduct($userId, $productId);
    }

    public function removeItem(int $userId, int $itemId): bool
    {
        return $this->wishlistRepository->removeItem($userId, $itemId);
    }

    public function clearWishlist(int $userId): Wishlist
    {
        return $this->wishlistRepository->clearWishlist($userId);
    }
}
