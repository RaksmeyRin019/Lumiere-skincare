<?php

namespace App\Interfaces;

use App\Models\Order;

interface CheckoutRepositoryInterface
{
    public function getCheckoutData(int $userId): array;

    public function placeOrder(int $userId, array $data): Order;
}
