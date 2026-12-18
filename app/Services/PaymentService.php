<?php

namespace App\Services;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentService implements PaymentServiceInterface
{
    public function __construct(
        protected PaymentRepositoryInterface $paymentRepository
    ) {}

    public function getPaymentByOrder(?int $userId,int $orderId): ?Payment 
    {
        return $this->paymentRepository->getPaymentByOrder(
            $userId,
            $orderId
        );
    }

    public function createPayment(?int $userId,int $orderId,array $data): Payment 
    {
        return $this->paymentRepository->createPayment(
            $userId,
            $orderId,
            $data
        );
    }

    public function getUserPayments(?int $userId): LengthAwarePaginator 
    {
        return $this->paymentRepository->getUserPayments($userId);
    }

    public function updateGatewayResponse(Payment $payment,array $response): Payment 
    {
        return $this->paymentRepository->updateGatewayResponse(
            $payment,
            $response
        );
    }

    public function verifyAndUpdatePayment(?int $userId,int $orderId,array $response): ?Payment 
    {
        return $this->paymentRepository->verifyAndUpdatePayment(
            $userId,
            $orderId,
            $response
        );
    }
}
