<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cleansers', 'description' => 'Facial cleansers for daily cleansing.'],
            ['name' => 'Toners', 'description' => 'Toners that help refresh and prepare the skin.'],
            ['name' => 'Serums', 'description' => 'Targeted skincare treatments.'],
            ['name' => 'Moisturizers', 'description' => 'Daily hydration and skin barrier care.'],
            ['name' => 'Sunscreens', 'description' => 'Sun protection for everyday use.'],
            ['name' => 'Masks', 'description' => 'Wash-off and leave-on facial masks.'],
            ['name' => 'Eye Care', 'description' => 'Products for the delicate eye area.'],
            ['name' => 'Body Care', 'description' => 'Body cleansing and moisturizing products.'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name'], 'parent_id' => null],
                $category + [
                    'parent_id' => null,
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
