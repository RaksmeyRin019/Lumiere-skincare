<?php

namespace App\Interfaces;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function getOrdersByUser(int $userId): LengthAwarePaginator;

    public function getOrderByUser(int $userId, int $orderId): ?Order;
}
