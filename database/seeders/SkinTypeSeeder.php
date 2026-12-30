<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkinTypeSeeder extends Seeder
{
    public function run(): void
    {
        $skinTypes = [
            ['name' => 'Normal Skin', 'description' => 'Generally balanced skin with minimal sensitivity.'],
            ['name' => 'Dry Skin', 'description' => 'Skin that may feel tight, rough, or flaky.'],
            ['name' => 'Oily Skin', 'description' => 'Skin that produces excess sebum and may look shiny.'],
            ['name' => 'Combination Skin', 'description' => 'A combination of oily and dry areas.'],
            ['name' => 'Sensitive Skin', 'description' => 'Skin that can react easily to products or environmental factors.'],
        ];

        foreach ($skinTypes as $skinType) {
            DB::table('skin_types')->updateOrInsert(
                ['name' => $skinType['name']],
                $skinType + ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
