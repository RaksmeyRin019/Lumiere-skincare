<?php

namespace App\Repositories;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class PaymentRepository implements PaymentRepositoryInterface
{
    /**
     * Get payment belonging to customer's order.
     */
    public function getPaymentByOrder(?int $userId,int $orderId): ?Payment 
    {
        return Payment::query()
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('order_id', $orderId)
            ->with('order')
            ->latest()
            ->first();
    }

    /**
     * Create a pending payment for customer's order.
     */
    public function createPayment(?int $userId,int $orderId,array $data): Payment 
    {
        return DB::transaction(function () use (
            $userId,
            $orderId,
            $data
        ) {
            // Lock order to prevent simultaneous duplicate requests.
            $order = Order::query()
                ->where('user_id', $userId)
                ->whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending and unpaid orders can receive payment.
            if (
                $order->status !== 'pending' ||
                $order->payment_status !== 'unpaid'
            ) {
                throw ValidationException::withMessages([
                    'order' => [
                        'This order cannot receive a new payment.',
                    ],
                ]);
            }

            // Return an existing pending payment instead of duplicating it.
            $existingPayment = Payment::query()
                ->where('order_id', $order->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            if ($existingPayment) {
                return $existingPayment->load('order');
            }

            // Create payment using trusted order amount and currency.
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_reference' => 'PAY-' . strtoupper(Str::random(12)),
                'provider' => $data['provider'] ?? null,
                'method' => $data['method'],
                'amount' => $order->total,
                'currency' => $order->currency,
                'status' => 'pending',
                'transaction_id' => null,
                'gateway_response' => null,
                'paid_at' => null,
            ]);

            return $payment->load('order');
        });
    }

    /**
     * Get payment history for customer.
     */
    public function getUserPayments(?int $userId): LengthAwarePaginator 
    {
        return Payment::query()
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('order')
            ->latest()
            ->paginate(10);
    }

    public function updateGatewayResponse(Payment $payment, array $response): Payment 
    {
        $payment->update([
            'gateway_response' => $response,
        ]);

        return $payment->fresh('order');
    }

    
    public function verifyAndUpdatePayment(?int $userId,int $orderId,array $response): ?Payment 
    {
        return DB::transaction(function () use (
            $userId,
            $orderId,
            $response
        ) {
            $transactionId = $response['status']['tran_id'] ?? null;

            if (! is_string($transactionId) || $transactionId === '') {
                throw new \RuntimeException(
                    'ABA transaction ID is missing from verification response.'
                );
            }

            $paymentQuery = Payment::query()
                ->where('order_id', $orderId)
                ->where('payment_reference', $transactionId)
                ->where('provider', 'ABA PayWay')
                ->whereHas('order', function ($query) use ($userId) {
                    if ($userId === null) {
                        $query->whereNull('user_id');
                    } else {
                        $query->where('user_id', $userId);
                    }
                });

            $payment = $paymentQuery
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return null;
            }

            $orderQuery = Order::query()->whereKey($orderId);

            if ($userId === null) {
                $orderQuery->whereNull('user_id');
            } else {
                $orderQuery->where('user_id', $userId);
            }

            $order = $orderQuery->lockForUpdate()->first();

            if (! $order) {
                return null;
            }

            $data = $response['data'] ?? [];
            $status = $response['status'] ?? [];

            if (($status['code'] ?? null) !== '00') {
                $payment->update([
                    'gateway_response' => $response,
                ]);

                return $payment->fresh('order');
            }

            $approved = (int) ($data['payment_status_code'] ?? -1) === 0
                && ($data['payment_status'] ?? null) === 'APPROVED';

            if (! $approved) {
                $payment->update([
                    'gateway_response' => $response,
                ]);

                return $payment->fresh('order');
            }

            // $expectedAmount = (float) $payment->amount
            //     + (float) $order->shipping_fee;
            $expectedAmount = (float) $payment->amount - (float) $payment->order->shipping_fee;

            $amountMatches = abs(
                (float) ($data['total_amount'] ?? 0) - $expectedAmount
            ) < 0.01;

            $currencyMatches = strtoupper(
                $data['payment_currency'] ?? ''
            ) === strtoupper($payment->currency);

            if (! $amountMatches || ! $currencyMatches) {
                // \Illuminate\Support\Facades\Log::warning(
                //     'ABA PAYMENT AMOUNT/CURRENCY MISMATCH',
                //     [
                //         'transaction_id' => $status['tran_id'] ?? null,
                //         'gateway_amount' => $data['total_amount'] ?? null,
                //         'payment_amount' => $payment->amount,
                //         'gateway_currency' => $data['payment_currency'] ?? null,
                //         'payment_currency' => $payment->currency,
                //     ]
                // );
                \Illuminate\Support\Facades\Log::info(
                    'ABA PAYMENT AMOUNT BREAKDOWN',
                    [
                        'payment_amount' => $payment->amount,
                        'shipping_fee' => $payment->order->shipping_fee,
                        'gateway_amount' => $data['total_amount'] ?? null,
                        'currency' => $payment->currency,
                    ]
                );

                throw new \RuntimeException(
                    'ABA payment amount or currency does not match the order.'
                );
            }

            if ($payment->status !== 'paid') {
                $payment->update([
                    'status' => 'paid',
                    'transaction_id' => $status['tran_id']
                        ?? $payment->payment_reference,
                    'gateway_response' => $response,
                    'paid_at' => now(),
                ]);
            }

            $order->update([
                'payment_status' => 'paid',
            ]);

            return $payment->fresh('order');
        });
    }

}
