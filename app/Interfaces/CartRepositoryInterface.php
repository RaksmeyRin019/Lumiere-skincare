<?php

namespace App\Interfaces;

use App\Models\Cart;

interface CartRepositoryInterface
{
    public function getCart(int $userId): Cart;

    public function addItem(int $userId, int $productId, int $quantity): Cart;

    public function updateItem(int $userId, int $itemId, int $quantity): Cart;

    public function removeItem(int $userId, int $itemId): Cart;

    public function clearCart(int $userId): Cart;
}
