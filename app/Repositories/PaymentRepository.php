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
    public function getPaymentByOrder(
        int $userId,
        int $orderId
    ): ?Payment {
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
    public function createPayment(
        int $userId,
        int $orderId,
        array $data
    ): Payment {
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
    public function getUserPayments(
        int $userId
    ): LengthAwarePaginator {
        return Payment::query()
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('order')
            ->latest()
            ->paginate(10);
    }
}
