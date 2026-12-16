<?php

namespace App\Services;

use App\Models\Order;

interface CheckoutServiceInterface
{
    public function getCheckoutData(int $userId): array;

    public function placeOrder(int $userId, array $data): Order;
}
