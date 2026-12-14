<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = $this->getActiveCart();

        $cartItems = $cart
            ? $cart->items()->with('product.brand')->get()
            : collect();

        $subtotal = $cartItems->sum(
            fn ($item) => (float) $item->unit_price * $item->quantity
        );

        return view('storefront.cart.index', compact(
            'cart',
            'cartItems',
            'subtotal'
        ));
    }

    /**
     * Add a product to the shopping cart.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        abort_unless($product->is_active, 404);

        $quantity = (int) $validated['quantity'];

        if ($product->stock < 1) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        $cart = $this->getActiveCart(create: true);

        $cartItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cartItem?->quantity ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Only ' . $product->stock . ' item(s) are available.'
            );
        }

        $unitPrice = $product->discount_price ?? $product->price;

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $newQuantity,
                'unit_price' => $unitPrice,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ]);
        }

        return redirect()
            ->route('storefront.cart')
            ->with('success', 'Product added to your cart.');
    }

    /**
     * Update a cart item's quantity.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getActiveCart();

        abort_unless($cart && $cart->id === $cartItem->cart_id, 404);

        $cartItem->load('product');

        if (! $cartItem->product || ! $cartItem->product->is_active) {
            return back()->with('error', 'This product is no longer available.');
        }

        $quantity = (int) $validated['quantity'];

        if ($quantity > $cartItem->product->stock) {
            return back()->with(
                'error',
                'Only ' . $cartItem->product->stock . ' item(s) are available.'
            );
        }

        $cartItem->update([
            'quantity' => $quantity,
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove a product from the cart.
     */
    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $cart = $this->getActiveCart();

        abort_unless($cart && $cart->id === $cartItem->cart_id, 404);

        $cartItem->delete();

        return back()->with('success', 'Product removed from your cart.');
    }

    /**
     * Get the active cart for the current customer or guest session.
     */
    
    private function getActiveCart(bool $create = false): ?Cart
    {
        if (auth()->check()) {
            $userId = auth()->id();

            $cart = Cart::query()
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->latest()
                ->first();

            if (! $cart && $create) {
                $cart = Cart::create([
                    'user_id' => $userId,
                    'session_id' => null,
                    'status' => 'active',
                ]);
            }

            return $cart;
        }

        $sessionId = session()->getId();

        $cart = Cart::query()
            ->where('session_id', $sessionId)
            ->whereNull('user_id')
            ->where('status', 'active')
            ->latest()
            ->first();

        if (! $cart && $create) {
            $cart = Cart::create([
                'user_id' => null,
                'session_id' => $sessionId,
                'status' => 'active',
            ]);
        }

        return $cart;
    }

}
