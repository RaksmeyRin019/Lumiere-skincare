<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'customer@lumiere.test')->value('id');

        if (!$userId) {
            return;
        }

        $reviews = [
            ['product' => 'Hydrating Facial Cleanser', 'rating' => 5, 'title' => 'Gentle and comfortable', 'comment' => 'Cleans my skin without leaving it feeling tight.'],
            ['product' => 'Niacinamide 10% + Zinc 1%', 'rating' => 4, 'title' => 'Nice lightweight serum', 'comment' => 'Light texture and easy to add to my routine.'],
            ['product' => 'Hyaluronic Acid 2% + B5', 'rating' => 5, 'title' => 'Great hydration', 'comment' => 'My skin feels hydrated after using this serum.'],
            ['product' => 'Moisturizing Cream', 'rating' => 5, 'title' => 'Good daily moisturizer', 'comment' => 'A rich cream that works well in my evening routine.'],
            ['product' => 'Mineral Sunscreen SPF 50', 'rating' => 4, 'title' => 'Useful daily sunscreen', 'comment' => 'Easy to keep in my daily skincare routine.'],
        ];

        foreach ($reviews as $review) {
            $productId = DB::table('products')->where('name', $review['product'])->value('id');

            if (!$productId) {
                continue;
            }

            DB::table('reviews')->updateOrInsert(
                [
                    'product_id' => $productId,
                    'user_id' => $userId,
                    'title' => $review['title'],
                ],
                [
                    'order_id' => null,
                    'rating' => $review['rating'],
                    'comment' => $review['comment'],
                    'status' => 'approved',
                    'approved_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
