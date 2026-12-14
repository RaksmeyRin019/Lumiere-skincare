<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Display the customer's wishlist.
     */
    public function index(): View
    {
        $wishlist = Wishlist::firstOrCreate(
            ['user_id' => auth()->id()],
            ['name' => 'My Wishlist']
        );

        $wishlist->load([
            'items.product.brand',
            'items.product.category',
            'items.product.images',
        ]);

        return view('storefront.wishlist.index', compact('wishlist'));
    }

    /**
     * Add a product to the wishlist.
     */
    public function store(Product $product): RedirectResponse
    {
        if (! $product->is_active) {
            return back()->with(
                'error',
                'This product is currently unavailable.'
            );
        }

        $wishlist = Wishlist::firstOrCreate(
            ['user_id' => auth()->id()],
            ['name' => 'My Wishlist']
        );

        $wishlistItem = $wishlist->items()
            ->where('product_id', $product->id)
            ->first();

        // If already saved, remove it.
        if ($wishlistItem) {
            $wishlistItem->delete();

            return back()->with(
                'success',
                'Product removed from your wishlist.'
            );
        }

        // Otherwise, add it.
        $wishlist->items()->create([
            'product_id' => $product->id,
        ]);

        return back()->with(
            'success',
            'Product added to your wishlist.'
        );
    }

    /**
     * Remove a product from the wishlist.
     */
    public function destroy(WishlistItem $wishlistItem): RedirectResponse
    {
        abort_unless(
            (int) $wishlistItem->wishlist->user_id === (int) auth()->id(),
            404
        );

        $wishlistItem->delete();

        return back()->with('success', 'Product removed from your wishlist.');
    }
}
