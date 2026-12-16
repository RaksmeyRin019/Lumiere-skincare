<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentServiceInterface;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentServiceInterface $paymentService
    ) {}

    /**
     * GET /api/my-orders/{id}/payment
     */
    public function show(Request $request, int $id)
    {
        $payment = $this->paymentService->getPaymentByOrder(
            $request->user()->id,
            $id
        );

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $payment,
        ]);
    }

    /**
     * POST /api/my-orders/{id}/payment
     */
    public function store(Request $request, int $id)
    {
        $validated = $request->validate([
            'method' => [
                'required',
                'string',
                'max:50',
            ],

            'provider' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $payment = $this->paymentService->createPayment(
            $request->user()->id,
            $id,
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Payment record created successfully.',
            'data' => $payment,
        ], 201);
    }

    /**
     * GET /api/my-payments
     */
    public function history(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->paymentService->getUserPayments(
                $request->user()->id
            ),
        ]);
    }
}
