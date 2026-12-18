<?php

namespace App\Interfaces;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PaymentRepositoryInterface
{
    public function getPaymentByOrder(
        ?int $userId,
        int $orderId
    ): ?Payment;

    public function createPayment(
        ?int $userId,
        int $orderId,
        array $data
    ): Payment;

    public function getUserPayments(
        ?int $userId
    ): LengthAwarePaginator;

    public function updateGatewayResponse(
        Payment $payment,
        array $response
    ): Payment;

    public function verifyAndUpdatePayment(
        ?int $userId,
        int $orderId,
        array $response
    ): ?Payment;
}
