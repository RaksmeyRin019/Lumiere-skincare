<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        // Replace these paths with real uploaded files when your banner images are ready.
        $banners = [
            [
                'title' => 'Your Daily Skincare Essentials',
                'subtitle' => 'Build a simple routine for healthy-looking skin.',
                'image' => 'banners/skincare-essentials.jpg',
                'button_text' => 'Shop Now',
                'button_url' => '/products',
                'placement' => 'homepage',
                'sort_order' => 1,
            ],
            [
                'title' => 'Hydration Starts Here',
                'subtitle' => 'Discover moisturizers and hydrating serums.',
                'image' => 'banners/hydration.jpg',
                'button_text' => 'Explore',
                'button_url' => '/products?category=moisturizers',
                'placement' => 'homepage',
                'sort_order' => 2,
            ],
            [
                'title' => 'Everyday Sun Protection',
                'subtitle' => 'Make sunscreen part of your daily routine.',
                'image' => 'banners/sun-care.jpg',
                'button_text' => 'Discover',
                'button_url' => '/products?category=sunscreens',
                'placement' => 'homepage',
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            DB::table('banners')->updateOrInsert(
                ['image' => $banner['image']],
                $banner + [
                    'starts_at' => now()->subDay(),
                    'ends_at' => now()->addMonths(6),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
