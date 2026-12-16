<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'skin_type_id' => ['nullable', 'integer', 'exists:skin_types,id'],
            'featured' => ['nullable', 'boolean'],
            'sort' => [
                'nullable',
                'string',
                'in:latest,price_low,price_high,name',
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $products = $this->productService->getProducts($filters);

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }


    public function show(int $product): JsonResponse
    {
        $productData = \App\Models\Product::query()
            ->where('is_active', true)
            ->with([
                'category',
                'brand',
                'images',
                'skinTypes',
                'ingredients',
            ])
            ->findOrFail($product);

        return response()->json([
            'success' => true,
            'message' => 'Product details retrieved successfully.',
            'data' => $productData,
        ], 200);
    }

}
