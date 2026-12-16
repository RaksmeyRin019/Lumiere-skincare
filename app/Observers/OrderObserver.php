<?php

namespace App\Observers;

use App\Models\Order;
use App\Notifications\OrderStatusNotification;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class OrderObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        if (! $order->user) {
            return;
        }

        $order->user->notify(
            new OrderStatusNotification(
                $order,
                'Order Placed',
                "Your order {$order->order_number} has been placed successfully."
            )
        );
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status') || ! $order->user) {
            return;
        }

        $messages = [
            'processing' => [
                'Order Processing',
                "Your order {$order->order_number} is being processed.",
            ],
            'shipped' => [
                'Order Shipped',
                "Your order {$order->order_number} has been shipped.",
            ],
            'delivered' => [
                'Order Delivered',
                "Your order {$order->order_number} has been delivered.",
            ],
            'cancelled' => [
                'Order Cancelled',
                "Your order {$order->order_number} has been cancelled.",
            ],
        ];

        $status = $order->status;

        if (! isset($messages[$status])) {
            return;
        }

        [$title, $message] = $messages[$status];

        $order->user->notify(
            new OrderStatusNotification(
                $order,
                $title,
                $message
            )
        );
    
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
