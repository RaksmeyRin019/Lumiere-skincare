<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id', 'name');
        $brandIds = DB::table('brands')->pluck('id', 'name');
        $skinTypeIds = DB::table('skin_types')->pluck('id', 'name');
        $ingredientIds = DB::table('ingredients')->pluck('id', 'name');

        $products = [
            [
                'name' => 'Hydrating Facial Cleanser',
                'category' => 'Cleansers', 'brand' => 'CeraVe',
                'short_description' => 'A gentle cleanser for normal to dry skin.',
                'description' => 'A non-foaming facial cleanser designed to cleanse while helping maintain the skin barrier.',
                'price' => 15.00, 'discount_price' => 12.00, 'stock' => 58,
                'benefits' => 'Cleanses gently; helps maintain the skin barrier; leaves skin feeling hydrated.',
                'how_to_use' => 'Massage onto wet skin, then rinse thoroughly. Use morning and evening.',
                'featured' => true,
                'skins' => ['Dry Skin', 'Sensitive Skin', 'Normal Skin'],
                'ingredients' => ['Ceramides', 'Hyaluronic Acid'],
            ],
            [
                'name' => 'Niacinamide 10% + Zinc 1%',
                'category' => 'Serums', 'brand' => 'The Ordinary',
                'short_description' => 'A serum for the appearance of uneven tone and excess oil.',
                'description' => 'A water-based serum formulated with niacinamide and zinc PCA.',
                'price' => 12.00, 'discount_price' => 10.00, 'stock' => 35,
                'benefits' => 'Helps improve the look of blemishes and visible shine.',
                'how_to_use' => 'Apply a few drops to the face in the morning or evening. Avoid combining with incompatible active products.',
                'featured' => true,
                'skins' => ['Oily Skin', 'Combination Skin'],
                'ingredients' => ['Niacinamide', 'Zinc PCA'],
            ],
            [
                'name' => 'Hyaluronic Acid 2% + B5',
                'category' => 'Serums', 'brand' => 'The Ordinary',
                'short_description' => 'A hydrating serum with hyaluronic acid.',
                'description' => 'A lightweight hydration-focused serum for daily skincare routines.',
                'price' => 14.00, 'discount_price' => null, 'stock' => 42,
                'benefits' => 'Helps attract and retain moisture for a plumper appearance.',
                'how_to_use' => 'Apply a few drops to damp skin before moisturizer.',
                'featured' => true,
                'skins' => ['Dry Skin', 'Normal Skin', 'Combination Skin'],
                'ingredients' => ['Hyaluronic Acid', 'Panthenol'],
            ],
            [
                'name' => 'Foaming Facial Cleanser',
                'category' => 'Cleansers', 'brand' => 'CeraVe',
                'short_description' => 'A foaming cleanser for normal to oily skin.',
                'description' => 'A daily cleanser that removes excess oil and impurities.',
                'price' => 16.00, 'discount_price' => 14.00, 'stock' => 30,
                'benefits' => 'Cleanses away dirt and excess oil without a harsh after-feel.',
                'how_to_use' => 'Massage onto wet skin and rinse. Use morning and evening.',
                'featured' => false,
                'skins' => ['Oily Skin', 'Combination Skin', 'Normal Skin'],
                'ingredients' => ['Niacinamide', 'Ceramides'],
            ],
            [
                'name' => 'Moisturizing Cream',
                'category' => 'Moisturizers', 'brand' => 'CeraVe',
                'short_description' => 'Rich daily moisturizer for dry skin.',
                'description' => 'A rich moisturizer to help keep skin feeling comfortable and hydrated.',
                'price' => 18.00, 'discount_price' => null, 'stock' => 25,
                'benefits' => 'Helps moisturize and support the skin barrier.',
                'how_to_use' => 'Apply liberally to the face and body as needed.',
                'featured' => true,
                'skins' => ['Dry Skin', 'Sensitive Skin'],
                'ingredients' => ['Ceramides', 'Hyaluronic Acid'],
            ],
            [
                'name' => 'Vitamin C Brightening Serum',
                'category' => 'Serums', 'brand' => 'La Roche-Posay',
                'short_description' => 'An antioxidant serum for brighter-looking skin.',
                'description' => 'A daily serum formulated to improve the appearance of dullness.',
                'price' => 29.00, 'discount_price' => 26.00, 'stock' => 18,
                'benefits' => 'Helps brighten the look of skin and provides antioxidant care.',
                'how_to_use' => 'Apply in the morning and follow with sunscreen.',
                'featured' => true,
                'skins' => ['Normal Skin', 'Combination Skin'],
                'ingredients' => ['Vitamin C', 'Tocopherol'],
            ],
            [
                'name' => 'AHA BHA Clarifying Toner',
                'category' => 'Toners', 'brand' => 'COSRX',
                'short_description' => 'A refreshing exfoliating toner.',
                'description' => 'A toner designed to refresh skin and support a smoother-looking texture.',
                'price' => 19.00, 'discount_price' => null, 'stock' => 22,
                'benefits' => 'Helps remove surface buildup and refresh the skin.',
                'how_to_use' => 'Apply after cleansing. Start gradually and use sunscreen during the day.',
                'featured' => false,
                'skins' => ['Oily Skin', 'Combination Skin'],
                'ingredients' => ['Glycolic Acid', 'Salicylic Acid'],
            ],
            [
                'name' => 'Daily Facial Moisturizer',
                'category' => 'Moisturizers', 'brand' => 'Cetaphil',
                'short_description' => 'Lightweight daily hydration.',
                'description' => 'A daily moisturizer for soft, comfortable-feeling skin.',
                'price' => 17.00, 'discount_price' => 15.00, 'stock' => 28,
                'benefits' => 'Helps moisturize and soften skin.',
                'how_to_use' => 'Apply evenly to clean skin.',
                'featured' => false,
                'skins' => ['Sensitive Skin', 'Normal Skin', 'Dry Skin'],
                'ingredients' => ['Panthenol', 'Glycerin'],
            ],
            [
                'name' => 'Retinol Renewal Serum',
                'category' => 'Serums', 'brand' => 'The Ordinary',
                'short_description' => 'A night serum with retinol.',
                'description' => 'A retinol-based serum for an evening skincare routine.',
                'price' => 21.00, 'discount_price' => null, 'stock' => 16,
                'benefits' => 'Helps improve the appearance of uneven texture and fine lines.',
                'how_to_use' => 'Use in the evening, introduce gradually, and wear sunscreen during the day.',
                'featured' => false,
                'skins' => ['Normal Skin', 'Combination Skin'],
                'ingredients' => ['Retinol', 'Squalane'],
            ],
            [
                'name' => 'Mineral Sunscreen SPF 50',
                'category' => 'Sunscreens', 'brand' => 'La Roche-Posay',
                'short_description' => 'Broad-spectrum daily sun protection.',
                'description' => 'A daily sunscreen product for outdoor and everyday use.',
                'price' => 25.00, 'discount_price' => 22.00, 'stock' => 40,
                'benefits' => 'Helps protect skin from UV exposure when used as directed.',
                'how_to_use' => 'Apply generously before sun exposure and reapply as directed on the product label.',
                'featured' => true,
                'skins' => ['Sensitive Skin', 'Normal Skin'],
                'ingredients' => ['Tocopherol'],
            ],
            [
                'name' => 'Centella Calming Cream',
                'category' => 'Moisturizers', 'brand' => 'COSRX',
                'short_description' => 'A comforting moisturizer for sensitive-feeling skin.',
                'description' => 'A cream formulated to moisturize and comfort the skin.',
                'price' => 20.00, 'discount_price' => 18.00, 'stock' => 20,
                'benefits' => 'Helps soothe and moisturize.',
                'how_to_use' => 'Apply an appropriate amount as the final step of your routine.',
                'featured' => false,
                'skins' => ['Sensitive Skin', 'Dry Skin'],
                'ingredients' => ['Centella Asiatica', 'Panthenol'],
            ],
            [
                'name' => 'Salicylic Acid 2% Solution',
                'category' => 'Serums', 'brand' => 'The Ordinary',
                'short_description' => 'A targeted exfoliating solution.',
                'description' => 'A leave-on exfoliating product formulated with salicylic acid.',
                'price' => 13.00, 'discount_price' => null, 'stock' => 24,
                'benefits' => 'Helps clear the look of congested pores.',
                'how_to_use' => 'Apply sparingly as directed. Avoid irritated skin and use sunscreen.',
                'featured' => false,
                'skins' => ['Oily Skin', 'Combination Skin'],
                'ingredients' => ['Salicylic Acid'],
            ],
            [
                'name' => 'Soothing Aloe Gel',
                'category' => 'Moisturizers', 'brand' => 'Neutrogena',
                'short_description' => 'A lightweight soothing gel moisturizer.',
                'description' => 'A lightweight gel texture for a refreshing moisturizing step.',
                'price' => 11.00, 'discount_price' => 9.50, 'stock' => 32,
                'benefits' => 'Helps hydrate and soothe the feel of skin.',
                'how_to_use' => 'Smooth over clean skin as needed.',
                'featured' => false,
                'skins' => ['Oily Skin', 'Combination Skin', 'Sensitive Skin'],
                'ingredients' => ['Aloe Vera', 'Panthenol'],
            ],
            [
                'name' => 'Peptide Eye Cream',
                'category' => 'Eye Care', 'brand' => 'The Ordinary',
                'short_description' => 'A moisturizing eye-area treatment.',
                'description' => 'A lightweight eye-area cream for daily moisturizing.',
                'price' => 22.00, 'discount_price' => null, 'stock' => 14,
                'benefits' => 'Helps keep the eye area moisturized.',
                'how_to_use' => 'Gently tap a small amount around the orbital bone.',
                'featured' => false,
                'skins' => ['Normal Skin', 'Dry Skin'],
                'ingredients' => ['Peptides', 'Hyaluronic Acid'],
            ],
            [
                'name' => 'Shea Butter Body Lotion',
                'category' => 'Body Care', 'brand' => 'Cetaphil',
                'short_description' => 'A nourishing body lotion for dry skin.',
                'description' => 'A daily body lotion designed to soften and moisturize.',
                'price' => 16.00, 'discount_price' => null, 'stock' => 26,
                'benefits' => 'Helps soften dry-feeling skin.',
                'how_to_use' => 'Apply generously to the body, especially after bathing.',
                'featured' => false,
                'skins' => ['Dry Skin', 'Sensitive Skin'],
                'ingredients' => ['Shea Butter', 'Urea'],
            ],
        ];

        foreach ($products as $item) {
            $categoryId = $categoryIds[$item['category']] ?? null;
            $brandId = $brandIds[$item['brand']] ?? null;

            if (!$categoryId) {
                continue;
            }

            $now = now();
            $productData = [
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'name' => $item['name'],
                'short_description' => $item['short_description'],
                'description' => $item['description'],
                'price' => $item['price'],
                'discount_price' => $item['discount_price'],
                'stock' => $item['stock'],
                'thumbnail' => null,
                'benefits' => $item['benefits'],
                'how_to_use' => $item['how_to_use'],
                'is_featured' => $item['featured'],
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ];

            DB::table('products')->updateOrInsert(
                ['name' => $item['name'], 'category_id' => $categoryId],
                $productData
            );

            $productId = DB::table('products')
                ->where('name', $item['name'])
                ->where('category_id', $categoryId)
                ->value('id');

            foreach ($item['skins'] as $skinName) {
                if (isset($skinTypeIds[$skinName])) {
                    DB::table('product_skin_types')->updateOrInsert(
                        ['product_id' => $productId, 'skin_type_id' => $skinTypeIds[$skinName]],
                        []
                    );
                }
            }

            foreach ($item['ingredients'] as $ingredientName) {
                if (isset($ingredientIds[$ingredientName])) {
                    DB::table('product_ingredients')->updateOrInsert(
                        ['product_id' => $productId, 'ingredient_id' => $ingredientIds[$ingredientName]],
                        ['concentration' => null]
                    );
                }
            }
        }
    }
}
