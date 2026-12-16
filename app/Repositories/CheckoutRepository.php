<?php

namespace App\Repositories;

use App\Interfaces\CheckoutRepositoryInterface;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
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

            // 1. Find and lock customer's active cart.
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

            // 2. Lock cart items.
            $cartItems = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Your shopping cart is empty.'],
                ]);
            }

            // 3. Verify address belongs to authenticated customer.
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

            // 4. Verify products, calculate subtotal and decrease stock.
            foreach ($cartItems as $cartItem) {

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

                $unitPrice = (float) $product->final_price;

                $lineTotal = round(
                    $unitPrice * $cartItem->quantity,
                    2
                );

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? null,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock', $cartItem->quantity);
            }

            $subtotal = round($subtotal, 2);

            // 5. Calculate coupon discount.
            $discountTotal = 0;
            $coupon = null;

            $couponCode = trim($data['coupon_code'] ?? '');

            if ($couponCode !== '') {

                // Lock coupon to prevent simultaneous usage-limit changes.
                $coupon = Coupon::query()
                    ->whereRaw('LOWER(code) = ?', [strtolower($couponCode)])
                    ->lockForUpdate()
                    ->first();

                if (!$coupon) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Coupon code not found.'],
                    ]);
                }

                $now = now();

                if (!$coupon->is_active) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['This coupon is inactive.'],
                    ]);
                }

                if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['This coupon is not available yet.'],
                    ]);
                }

                if ($coupon->expires_at && $now->gt($coupon->expires_at)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['This coupon has expired.'],
                    ]);
                }

                if (
                    $coupon->usage_limit !== null &&
                    $coupon->used_count >= $coupon->usage_limit
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Coupon usage limit has been reached.'],
                    ]);
                }

                if ($subtotal < (float) $coupon->minimum_order_amount) {
                    throw ValidationException::withMessages([
                        'coupon_code' => [
                            'Your order does not meet the minimum order amount.',
                        ],
                    ]);
                }

                // Check customer usage limit.
                if ($coupon->usage_per_user !== null) {

                    $usageCount = CouponUsage::query()
                        ->where('coupon_id', $coupon->id)
                        ->where('user_id', $userId)
                        ->count();

                    if ($usageCount >= $coupon->usage_per_user) {
                        throw ValidationException::withMessages([
                            'coupon_code' => [
                                'You have reached the usage limit for this coupon.',
                            ],
                        ]);
                    }
                }

                // Calculate percentage or fixed discount.
                if ($coupon->type === 'percentage') {

                    $discountTotal = $subtotal *
                        ((float) $coupon->value / 100);

                    if ($coupon->maximum_discount !== null) {
                        $discountTotal = min(
                            $discountTotal,
                            (float) $coupon->maximum_discount
                        );
                    }

                } elseif ($coupon->type === 'fixed') {

                    $discountTotal = (float) $coupon->value;

                } else {

                    throw ValidationException::withMessages([
                        'coupon_code' => ['Unsupported coupon discount type.'],
                    ]);
                }

                // Discount cannot exceed subtotal.
                $discountTotal = round(
                    min($discountTotal, $subtotal),
                    2
                );
            }

            // 6. Calculate final order total.
            $shippingFee = 0;
            $taxTotal = 0;

            $total = round(
                $subtotal + $shippingFee + $taxTotal - $discountTotal,
                2
            );

            // 7. Create order.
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

            // 8. Create order items.
            $order->items()->createMany($orderItems);

            // 9. Record coupon usage only if a coupon was applied.
            if ($coupon) {

                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $userId,
                    'order_id' => $order->id,
                    'discount_amount' => $discountTotal,
                    'used_at' => now(),
                ]);

                $coupon->increment('used_count');
            }

            // 10. Clear cart after successful order creation.
            $cart->items()->delete();

            return $order->load('items.product', 'address');
        });
    }
}
