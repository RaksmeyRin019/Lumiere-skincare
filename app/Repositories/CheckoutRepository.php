<?php

namespace App\Repositories;

use App\Interfaces\CheckoutRepositoryInterface;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class CheckoutRepository implements CheckoutRepositoryInterface
{
    public function getCheckoutData(int $userId): array
    {
        $cart = Cart::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->with('items.product')
            ->first();

        $addresses = Address::query()
            ->where('user_id', $userId)
            ->get();

        $items = $cart?->items ?? collect();

        $subtotal = $items->sum(function ($item) {
            return $item->quantity *
                (float) $item->product->final_price;
        });

        return [
            'cart' => $cart,
            'addresses' => $addresses,
            'total_items' => $items->sum('quantity'),
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'shipping_fee' => '0.00',
            'discount_total' => '0.00',
            'tax_total' => '0.00',
            'total' => number_format($subtotal, 2, '.', ''),
        ];
    }

    public function placeOrder(int $userId, array $data): Order
    {
        return DB::transaction(function () use ($userId, $data) {

            // Find and lock customer's active cart.
            $cart = Cart::query()
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => ['Your shopping cart is empty.'],
                ]);
            }

            // Lock cart items.
            $cartItems = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Your shopping cart is empty.'],
                ]);
            }

            // Verify address belongs to authenticated customer.
            $address = Address::query()
                ->where('user_id', $userId)
                ->whereKey($data['address_id'])
                ->first();

            if (!$address) {
                throw ValidationException::withMessages([
                    'address_id' => ['The selected address is invalid.'],
                ]);
            }

            $user = \App\Models\User::findOrFail($userId);

            $orderItems = [];
            $subtotal = 0;

            foreach ($cartItems as $cartItem) {

                // Lock product to prevent concurrent stock changes.
                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'product' => [
                            'A product in your cart is no longer available.',
                        ],
                    ]);
                }

                if ($product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => [
                            "Insufficient stock for {$product->name}. Available stock: {$product->stock}.",
                        ],
                    ]);
                }

                // Use current database price, including discount.
                $unitPrice = (float) $product->final_price;

                $lineTotal = $unitPrice * $cartItem->quantity;

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? null,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                // Decrease stock.
                $product->decrement('stock', $cartItem->quantity);
            }

            // Initial shipping and tax rules.
            $shippingFee = 0;
            $discountTotal = 0;
            $taxTotal = 0;

            $total = $subtotal
                + $shippingFee
                + $taxTotal
                - $discountTotal;

            // Create order.
            $order = Order::create([
                'user_id' => $userId,
                'address_id' => $address->id,

                'order_number' => 'LM-' . strtoupper(Str::random(10)),

                'customer_name' => $address->recipient_name,
                'customer_email' => $user->email,
                'customer_phone' => $address->phone,

                'shipping_address' => trim(
                    $address->address_line_1 . ' ' .
                    ($address->address_line_2 ?? '')
                ),

                'shipping_city' => $address->city,
                'shipping_province' => $address->province,
                'shipping_postal_code' => $address->postal_code,
                'shipping_country' => $address->country,

                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'shipping_fee' => $shippingFee,
                'tax_total' => $taxTotal,
                'total' => $total,

                'currency' => 'USD',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $data['payment_method'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
                'placed_at' => now(),
            ]);

            // Create order items.
            $order->items()->createMany($orderItems);

            // Clear cart after successful order creation.
            $cart->items()->delete();

            return $order->load('items.product', 'address');
        });
    }
}
