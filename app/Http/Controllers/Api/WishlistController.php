<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WishlistServiceInterface;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    protected WishlistServiceInterface $wishlistService;

    public function __construct(WishlistServiceInterface $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    /**
     * Get customer wishlist.
     */
    public function index(Request $request)
    {
        $wishlist = $this->wishlistService->getWishlist(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Wishlist retrieved successfully.',
            'data' => $wishlist,
        ], 200);
    }

    /**
     * Add product to wishlist.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $wishlist = $this->wishlistService->addProduct(
            $request->user()->id,
            $validated['product_id']
        );

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist successfully.',
            'data' => $wishlist,
        ], 200);
    }

    /**
     * Remove one wishlist item.
     */
    public function destroy(Request $request, int $id)
    {
        $deleted = $this->wishlistService->removeItem(
            $request->user()->id,
            $id
        );

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Wishlist item not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Wishlist item removed successfully.',
        ], 200);
    }

    /**
     * Clear all wishlist items.
     */
    public function clear(Request $request)
    {
        $wishlist = $this->wishlistService->clearWishlist(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Wishlist cleared successfully.',
            'data' => $wishlist,
        ], 200);
    }
}
