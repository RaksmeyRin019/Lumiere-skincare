<?php

namespace App\View\Composers;

use App\Models\Cart;
use App\Models\WishlistItem;
use Illuminate\View\View;

class StorefrontComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();

        $wishlistCount = 0;
        $cartCount = 0;

        if ($user) {
            $wishlistCount = WishlistItem::query()
                ->whereHas('wishlist', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->count();
        }

        $cartQuery = Cart::query()
            ->where('status', 'active');

        if ($user) {
            $cartQuery->where('user_id', $user->id);
        } else {
            $cartQuery
                ->whereNull('user_id')
                ->where('session_id', session()->getId());
        }

        $cartCount = (int) (
            $cartQuery
                ->latest()
                ->withSum('items', 'quantity')
                ->value('items_sum_quantity') ?? 0
        );

        $view->with([
            'wishlistCount' => $wishlistCount,
            'cartCount' => $cartCount,
        ]);
    }
}