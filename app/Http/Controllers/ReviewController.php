<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'comment' => ['nullable', 'string', 'max:3000'],
        ]);

        // Prevent a customer from reviewing the same product twice.
        $existingReview = Review::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->exists();

        if ($existingReview) {
            return back()->with(
                'error',
                'You have already reviewed this product.'
            );
        }

        // Verify that the customer has ordered this product.
        $order = Order::query()
            ->where('user_id', auth()->id())
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->latest('placed_at')
            ->first();

        if (! $order) {
            return back()->with(
                'error',
                'You must purchase this product before reviewing it.'
            );
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Your review has been submitted and is awaiting approval.'
        );
    }
}
