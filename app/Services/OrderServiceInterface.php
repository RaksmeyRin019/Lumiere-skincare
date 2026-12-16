<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderServiceInterface
{
    public function getOrdersByUser(int $userId): LengthAwarePaginator;

    public function getOrderByUser(int $userId, int $orderId): ?Order;

    public function cancelOrder(int $userId, int $orderId): ?Order;
}
