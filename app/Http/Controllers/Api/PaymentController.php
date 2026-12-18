<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentServiceInterface;
use App\Services\PayWayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentServiceInterface $paymentService,
        protected PayWayService $payWayService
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
        // Create or reuse the pending payment record.
        $payment = $this->paymentService->createPayment(
            $request->user()->id,
            $id,
            [
                'method' => 'abapay_khqr',
                'provider' => 'ABA PayWay',
            ]
        );

        // Avoid creating another ABA purchase for an existing QR.
        if (! empty($payment->gateway_response)) {
            return response()->json([
                'success' => true,
                'message' => 'Existing ABA payment found.',
                'data' => [
                    'payment' => $payment,
                    'aba' => $payment->gateway_response,
                ],
            ]);
        }

        $order = $payment->order;

        // Split customer name into first and last name.
        $nameParts = preg_split(
            '/\s+/',
            trim($order->customer_name ?? 'Customer'),
            2
        );

        try {
            $abaResponse = $this->payWayService->createPurchase([
                'tran_id' => $payment->payment_reference,
                'amount' => $payment->amount,
                'currency' => $payment->currency,

                'firstname' => $nameParts[0] ?? 'Customer',
                'lastname' => $nameParts[1] ?? '',
                'email' => $order->customer_email ?? '',
                'phone' => $order->customer_phone ?? '',

                'ios_scheme' => config('services.payway.ios_scheme'),
                'android_scheme' => config('services.payway.android_scheme'),
            ]);

            // Save the original ABA response.
            $payment = $this->paymentService->updateGatewayResponse(
                $payment,
                $abaResponse
            );

            return response()->json([
                'success' => true,
                'message' => 'ABA KHQR payment created successfully.',
                'data' => [
                    'payment' => $payment,
                    'aba' => $abaResponse,
                ],
            ], 201);

        } catch (RuntimeException $e) {
            Log::error('ABA PayWay purchase failed', [
                'payment_reference' => $payment->payment_reference,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create ABA payment. Please try again.',
            ], 502);
        }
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

    /**
     * POST /api/my-orders/{id}/payment/verify
     */
    public function verify(Request $request, int $id)
    {
        $userId = $request->user()->id;

        // Find the customer's payment.
        $payment = $this->paymentService->getPaymentByOrder(
            $userId,
            $id
        );

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found.',
            ], 404);
        }

        if ($payment->status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Payment has already been verified.',
                'data' => $payment,
            ]);
        }

        try {
            // Ask ABA to verify the actual transaction.
            $abaResponse = $this->payWayService->checkTransaction(
                $payment->payment_reference
            );

            $payment = $this->paymentService->verifyAndUpdatePayment(
                $userId,
                $id,
                $abaResponse
            );

            if (! $payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found.',
                ], 404);
            }

            if ($payment->status === 'paid') {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment verified successfully.',
                    'data' => $payment,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment is not completed yet.',
                'data' => [
                    'payment' => $payment,
                    'aba_status' => $abaResponse['data']['payment_status']
                        ?? 'UNKNOWN',
                ],
            ]);

        } catch (\Throwable $e) {
            Log::error('ABA payment verification failed', [
                'payment_reference' => $payment->payment_reference,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify ABA payment.',
            ], 502);
        }
    }
}
