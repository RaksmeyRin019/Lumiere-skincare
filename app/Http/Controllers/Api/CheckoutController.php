<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CheckoutServiceInterface;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
     public function __construct(
        protected CheckoutServiceInterface $checkoutService
    ) {}

    /**
     * Get checkout information.
     */
    public function index(Request $request)
    {
        $checkout = $this->checkoutService->getCheckoutData(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'data' => $checkout,
        ]);
    }

    /**
     * Create order from cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id' => [
                'required',
                'integer',
            ],

            'coupon_code' => [
                'nullable',
                'string',
                'max:100',
            ],

            'payment_method' => [
                'nullable',
                'string',
                'max:50',
            ],

            'customer_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $order = $this->checkoutService->placeOrder(
            $request->user()->id,
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully.',
            'data' => [
                'order' => $order,
            ],
        ], 201);
    }
}
