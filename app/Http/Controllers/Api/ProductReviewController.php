<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProductReviewController extends Controller
{
    public function index(Request $request, int $product): JsonResponse
    {
        $productData = Product::query()
            ->where('is_active', true)
            ->findOrFail($product);

        $reviews = $productData->reviews()
            ->where('status', 'approved')
            ->with('user:id,name')
            ->latest()
            ->paginate(5);

        $averageRating = $productData->reviews()
            ->where('status', 'approved')
            ->avg('rating');

        $totalReviews = $productData->reviews()
            ->where('status', 'approved')
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Product reviews retrieved successfully.',
            'data' => [
                'average_rating' => round((float) ($averageRating ?? 0), 1),
                'total_reviews' => $totalReviews,
                'reviews' => $reviews->items(),
            ],
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ],
        ], 200);
    }

    public function store(Request $request, int $product): JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $productData = Product::query()
            ->where('is_active', true)
            ->findOrFail($product);

        // Find a delivered order belonging to this customer
        // that contains this product.
        $order = Order::query()
            ->where('user_id', $request->user()->id)
            ->whereNotNull('delivered_at')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product);
            })
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'You can only review products from delivered orders.',
            ], 403);
        }

        // Prevent duplicate reviews for the same product and order.
        $existingReview = Review::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product)
            ->where('order_id', $order->id)
            ->exists();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product for this order.',
            ], 409);
        }

        $review = Review::create([
            'product_id' => $productData->id,
            'user_id' => $request->user()->id,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully. Waiting for admin approval.',
            'data' => $review,
        ], 201);
    }
}
