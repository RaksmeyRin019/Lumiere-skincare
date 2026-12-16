<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PaymentServiceInterface
{
    public function getPaymentByOrder(
        int $userId,
        int $orderId
    ): ?Payment;

    public function createPayment(
        int $userId,
        int $orderId,
        array $data
    ): Payment;

    public function getUserPayments(
        int $userId
    ): LengthAwarePaginator;
}
