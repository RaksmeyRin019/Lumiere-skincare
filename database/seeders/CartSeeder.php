<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'customer@lumiere.test')->value('id');

        if (!$userId) {
            return;
        }

        $cartId = DB::table('carts')
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->value('id');

        if (!$cartId) {
            $cartId = DB::table('carts')->insertGetId([
                'user_id' => $userId,
                'session_id' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $items = [
            ['name' => 'Hydrating Facial Cleanser', 'quantity' => 1],
            ['name' => 'Niacinamide 10% + Zinc 1%', 'quantity' => 2],
        ];

        foreach ($items as $item) {
            $product = DB::table('products')->where('name', $item['name'])->first();

            if (!$product) {
                continue;
            }

            DB::table('cart_items')->updateOrInsert(
                ['cart_id' => $cartId, 'product_id' => $product->id],
                [
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->discount_price ?? $product->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
