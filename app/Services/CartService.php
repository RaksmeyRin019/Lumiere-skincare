<?php

namespace App\Services;

use App\Interfaces\CartRepositoryInterface;
use App\Models\Cart;

class CartService implements CartServiceInterface
{
    public function __construct(
        protected CartRepositoryInterface $cartRepository
    ) {}

    public function getCart(int $userId): Cart
    {
        return $this->cartRepository->getCart($userId);
    }

    public function addItem(
        int $userId,
        int $productId,
        int $quantity
    ): Cart {
        return $this->cartRepository->addItem(
            $userId,
            $productId,
            $quantity
        );
    }

    public function updateItem(
        int $userId,
        int $itemId,
        int $quantity
    ): Cart {
        return $this->cartRepository->updateItem(
            $userId,
            $itemId,
            $quantity
        );
    }

    public function removeItem(int $userId, int $itemId): Cart
    {
        return $this->cartRepository->removeItem($userId, $itemId);
    }

    public function clearCart(int $userId): Cart
    {
        return $this->cartRepository->clearCart($userId);
    }
}
