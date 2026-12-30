<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'customer@lumiere.test')->value('id');

        if (!$userId) {
            return;
        }

        DB::table('wishlists')->updateOrInsert(
            ['user_id' => $userId, 'name' => 'My Wishlist'],
            ['created_at' => now(), 'updated_at' => now()]
        );

        $wishlistId = DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('name', 'My Wishlist')
            ->value('id');

        $productNames = [
            'Hyaluronic Acid 2% + B5',
            'Vitamin C Brightening Serum',
            'Mineral Sunscreen SPF 50',
        ];

        foreach ($productNames as $name) {
            $productId = DB::table('products')->where('name', $name)->value('id');

            if ($productId) {
                DB::table('wishlist_items')->updateOrInsert(
                    ['wishlist_id' => $wishlistId, 'product_id' => $productId],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
