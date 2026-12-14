<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Override;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    
    protected array $orderItems = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->orderItems = $data['order_items'] ?? [];

        unset($data['order_items']);

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            if (empty($this->orderItems)) {
                throw ValidationException::withMessages([
                    'order_items' => 'Please add at least one product.',
                ]);
            }

            $subtotal = 0;
            $preparedItems = [];

            // 1. Validate products and calculate subtotal.
            foreach ($this->orderItems as $item) {

                $product = Product::whereKey($item['product_id'] ?? null)
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'order_items' => 'A selected product does not exist or is inactive.',
                    ]);
                }

                $quantity = (int) ($item['quantity'] ?? 0);

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'order_items' => 'Product quantity must be at least 1.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'order_items' => "Insufficient stock for {$product->name}.",
                    ]);
                }

                $price = (float) (
                    $product->discount_price ?? $product->price
                );

                $lineTotal = round($price * $quantity, 2);

                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = (float) ($data['discount_total'] ?? 0);
            $shipping = (float) ($data['shipping_fee'] ?? 0);
            $tax = (float) ($data['tax_total'] ?? 0);

            if ($discount < 0 || $discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_total' => 'Invalid discount amount.',
                ]);
            }

            if ($shipping < 0 || $tax < 0) {
                throw ValidationException::withMessages([
                    'shipping_fee' => 'Shipping fee and tax cannot be negative.',
                ]);
            }

            $total = round(
                $subtotal - $discount + $shipping + $tax,
                2
            );

            // 3. Create order.
            $order = Order::create([
                ...$data,
                'subtotal' => round($subtotal, 2),
                'discount_total' => $discount,
                'shipping_fee' => $shipping,
                'tax_total' => $tax,
                'total' => $total,
            ]);

            foreach ($preparedItems as $item) {

                $product = $item['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'line_total' => $item['line_total'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $order;
        });
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
