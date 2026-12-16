<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartServiceInterface;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartServiceInterface $cartService
    ) {}

    private function cartResponse($cart)
    {
        $subtotal = $cart->items->sum(function ($item) {
            return $item->quantity * (float) $item->unit_price;
        });

        $totalItems = $cart->items->sum('quantity');

        return response()->json([
            'success' => true,
            'data' => [
                'cart' => $cart,
                'total_items' => $totalItems,
                'subtotal' => number_format($subtotal, 2, '.', ''),
            ],
        ]);
    }

    public function index(Request $request)
    {
        $cart = $this->cartService->getCart(
            $request->user()->id
        );

        return $this->cartResponse($cart);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cartService->addItem(
            $request->user()->id,
            $validated['product_id'],
            $validated['quantity']
        );

        return $this->cartResponse($cart);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cartService->updateItem(
            $request->user()->id,
            $id,
            $validated['quantity']
        );

        return $this->cartResponse($cart);
    }

    public function destroy(Request $request, int $id)
    {
        $cart = $this->cartService->removeItem(
            $request->user()->id,
            $id
        );

        return $this->cartResponse($cart);
    }

    public function clear(Request $request)
    {
        $cart = $this->cartService->clearCart(
            $request->user()->id
        );

        return $this->cartResponse($cart);
    }
}
