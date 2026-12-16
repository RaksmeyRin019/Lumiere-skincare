<?php

namespace App\Services;

use App\Interfaces\CheckoutRepositoryInterface;
use App\Models\Order;

class CheckoutService implements CheckoutServiceInterface
{
    public function __construct(
        protected CheckoutRepositoryInterface $checkoutRepository
    ) {}

    public function getCheckoutData(int $userId): array
    {
        return $this->checkoutRepository->getCheckoutData($userId);
    }

    public function placeOrder(int $userId, array $data): Order
    {
        return $this->checkoutRepository->placeOrder(
            $userId,
            $data
        );
    }
}
