<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            ['name' => 'Hyaluronic Acid', 'description' => 'A humectant that attracts water.', 'benefits' => 'Helps hydrate and plump the skin.'],
            ['name' => 'Niacinamide', 'description' => 'A form of vitamin B3.', 'benefits' => 'Supports the skin barrier and helps improve uneven tone.'],
            ['name' => 'Salicylic Acid', 'description' => 'A beta hydroxy acid (BHA).', 'benefits' => 'Helps exfoliate inside pores.'],
            ['name' => 'Glycolic Acid', 'description' => 'An alpha hydroxy acid (AHA).', 'benefits' => 'Helps remove dead surface skin cells.'],
            ['name' => 'Ceramides', 'description' => 'Lipids naturally found in the skin barrier.', 'benefits' => 'Help support and protect the skin barrier.'],
            ['name' => 'Retinol', 'description' => 'A vitamin A derivative.', 'benefits' => 'Helps improve the appearance of fine lines and texture.'],
            ['name' => 'Vitamin C', 'description' => 'An antioxidant skincare ingredient.', 'benefits' => 'Helps brighten the look of skin.'],
            ['name' => 'Panthenol', 'description' => 'Pro-vitamin B5.', 'benefits' => 'Helps soothe and moisturize skin.'],
            ['name' => 'Centella Asiatica', 'description' => 'A botanical skincare ingredient.', 'benefits' => 'Helps calm the feel of stressed skin.'],
            ['name' => 'Aloe Vera', 'description' => 'A plant-derived moisturizing ingredient.', 'benefits' => 'Helps soothe and hydrate.'],
            ['name' => 'Squalane', 'description' => 'A lightweight emollient.', 'benefits' => 'Helps soften skin and reduce moisture loss.'],
            ['name' => 'Peptides', 'description' => 'Short chains of amino acids.', 'benefits' => 'Support the appearance of smoother skin.'],
            ['name' => 'Zinc PCA', 'description' => 'A zinc salt of pyrrolidone carboxylic acid.', 'benefits' => 'Helps manage excess surface oil.'],
            ['name' => 'Shea Butter', 'description' => 'A plant-derived butter.', 'benefits' => 'Helps soften and condition dry skin.'],
            ['name' => 'Green Tea Extract', 'description' => 'An antioxidant-rich botanical extract.', 'benefits' => 'Helps soothe and protect the skin.'],
            ['name' => 'Allantoin', 'description' => 'A skin-conditioning ingredient.', 'benefits' => 'Helps soften and soothe skin.'],
            ['name' => 'Lactic Acid', 'description' => 'An alpha hydroxy acid (AHA).', 'benefits' => 'Provides gentle surface exfoliation.'],
            ['name' => 'Azelaic Acid', 'description' => 'A dicarboxylic acid used in skincare.', 'benefits' => 'Helps improve the appearance of uneven tone.'],
            ['name' => 'Urea', 'description' => 'A naturally occurring moisturizing factor.', 'benefits' => 'Helps hydrate and soften rough skin.'],
            ['name' => 'Tocopherol', 'description' => 'Vitamin E.', 'benefits' => 'Provides antioxidant skin-conditioning support.'],
            ['name' => 'Glycerin', 'description' => 'A widely used humectant.', 'benefits' => 'Helps attract water and maintain skin hydration.'],
        ];

        foreach ($ingredients as $ingredient) {
            $ingredient['name'] = trim($ingredient['name']);
            DB::table('ingredients')->updateOrInsert(
                ['name' => $ingredient['name']],
                $ingredient + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
