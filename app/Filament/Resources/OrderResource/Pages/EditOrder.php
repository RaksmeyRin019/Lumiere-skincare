<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['order_items'] = $this->record
            ->items()
            ->get()
            ->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ])
            ->toArray();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model {

        $orderItems = $data['order_items'] ?? [];

        unset($data['order_items']);

        if (empty($orderItems)) {
            throw ValidationException::withMessages([
                'order_items' => 'Please add at least one product.',
            ]);
        }

        return DB::transaction(function () use ($record, $data, $orderItems) {

            $oldItems = $record->items()->get();

            $oldQuantities = $oldItems
                ->groupBy('product_id')
                ->map(fn ($items) => $items->sum('quantity'))
                ->all();

            $oldPrices = $oldItems
                ->groupBy('product_id')
                ->map(fn ($items) => (float) $items->first()->unit_price)
                ->all();
            $newQuantities = [];

            foreach ($orderItems as $item) {

                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($productId < 1 || $quantity < 1) {
                    throw ValidationException::withMessages([
                        'order_items' => 'Please select a valid product and quantity.',
                    ]);
                }

                $newQuantities[$productId] =
                    ($newQuantities[$productId] ?? 0) + $quantity;
            }

            $productIds = collect(array_keys($oldQuantities))
                ->merge(array_keys($newQuantities))
                ->unique()
                ->sort()
                ->values();

            $products = Product::withTrashed()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $preparedItems = [];

            foreach ($orderItems as $item) {

                $productId = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];

                $product = $products->get($productId);

                if (! $product || $product->trashed() || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'order_items' => 'A selected product is unavailable.',
                    ]);
                }

                $price = $oldPrices[$productId]
                    ?? (float) ($product->discount_price ?? $product->price);

                $lineTotal = round($price * $quantity, 2);

                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product_id' => $productId,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                ];
            }
            foreach ($productIds as $productId) {

                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'order_items' => 'An existing order product could not be found.',
                    ]);
                }

                $oldQuantity = (int) ($oldQuantities[$productId] ?? 0);
                $newQuantity = (int) ($newQuantities[$productId] ?? 0);

                $difference = $newQuantity - $oldQuantity;

                if ($difference > 0 && $product->stock < $difference) {
                    throw ValidationException::withMessages([
                        'order_items' => "Insufficient stock for {$product->name}.",
                    ]);
                }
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
                    'shipping_fee' => 'Shipping and tax cannot be negative.',
                ]);
            }

            if ($record->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'order' => 'Cancelled orders cannot be edited.',
                ]);
            }

            if (($data['status'] ?? null) === 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Please use the Cancel Order action to cancel this order.',
                ]);
            }

            $total = round(
                $subtotal - $discount + $shipping + $tax,
                2
            );

            $record->update([
                ...$data,
                'subtotal' => round($subtotal, 2),
                'discount_total' => $discount,
                'shipping_fee' => $shipping,
                'tax_total' => $tax,
                'total' => $total,
            ]);

            foreach ($productIds as $productId) {

                $product = $products->get($productId);

                $oldQuantity = (int) ($oldQuantities[$productId] ?? 0);
                $newQuantity = (int) ($newQuantities[$productId] ?? 0);

                $difference = $newQuantity - $oldQuantity;

                if ($difference !== 0) {
                    $product->stock -= $difference;
                    $product->save();
                }
            }
            $record->items()->delete();

            foreach ($preparedItems as $item) {
                $record->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_sku' => null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $record;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
