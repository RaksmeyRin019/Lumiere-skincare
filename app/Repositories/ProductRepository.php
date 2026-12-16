<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function getProducts(array $filters = []): LengthAwarePaginator
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with([
                'brand',
                'category',
                'images',
                'skinTypes',
            ]);

        // Search products
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Brand filter
        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        // Skin type filter
        if (!empty($filters['skin_type_id'])) {
            $query->whereHas('skinTypes', function ($q) use ($filters) {
                $q->where('skin_types.id', $filters['skin_type_id']);
            });
        }

        // Featured products
        if (isset($filters['featured'])) {
            $query->where('is_featured', $filters['featured']);
        }

        // Sorting
        match ($filters['sort'] ?? 'latest') {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'name' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        return $query->paginate($filters['per_page'] ?? 12);
    }
}
