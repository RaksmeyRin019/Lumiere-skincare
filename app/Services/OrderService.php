<?php

namespace App\Services;

use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderService implements OrderServiceInterface
{
    protected OrderRepositoryInterface $orderRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository
    ) {
        $this->orderRepository = $orderRepository;
    }

    public function getOrdersByUser(int $userId): LengthAwarePaginator
    {
        return $this->orderRepository->getOrdersByUser($userId);
    }

    public function getOrderByUser(int $userId, int $orderId): ?Order
    {
        return $this->orderRepository->getOrderByUser($userId, $orderId);
    }

    public function cancelOrder(int $userId, int $orderId): ?Order
    {
        return $this->orderRepository->cancelOrder(
            $userId,
            $orderId
        );
    }
}
