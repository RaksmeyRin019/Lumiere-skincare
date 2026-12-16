<?php

namespace App\Repositories;

use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{
    public function getOrdersByUser(int $userId): LengthAwarePaginator
    {
        return Order::query()
            ->where('user_id', $userId)
            ->withCount('items')
            ->orderByDesc('placed_at')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function getOrderByUser(int $userId, int $orderId): ?Order
    {
        return Order::query()
            ->where('user_id', $userId)
            ->where('id', $orderId)
            ->with([
                'items.product',
                'payments',
            ])
            ->first();
    }

    public function cancelOrder(int $userId, int $orderId): ?Order
    {
        return DB::transaction(function () use ($userId, $orderId) {

            // Find and lock the order belonging to this user.
            $order = Order::query()
                ->where('user_id', $userId)
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return null;
            }

            // Only pending and unpaid orders can be cancelled.
            if (
                $order->status !== 'pending' ||
                $order->payment_status !== 'unpaid'
            ) {
                return null;
            }

            // Get order items.
            $items = $order->items()
                ->lockForUpdate()
                ->get();

            // Restore product stock.
            foreach ($items as $item) {

                if (!$item->product_id) {
                    continue;
                }

                $product = Product::withTrashed()
                    ->whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Update order status.
            $order->update([
                'status' => 'cancelled',
            ]);

            return $order->fresh([
                'items.product',
                'payments',
            ]);
        });
    }
}
