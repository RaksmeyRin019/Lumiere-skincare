<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentServiceInterface;
use App\Services\PayWayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PayWayCallbackController extends Controller
{
    public function __construct(
        protected PaymentServiceInterface $paymentService,
        protected PayWayService $payWayService
    ) {}

    public function handle(Request $request): JsonResponse
    {

        // TEMPORARY: Check whether ABA callback reaches Laravel.
        Log::info('ABA CALLBACK RECEIVED', [
            'headers' => [
                'content-type' => $request->header('Content-Type'),
                'signature_received' => $request->hasHeader('X-PayWay-HMAC-SHA512'),
            ],
            'body' => $request->getContent(),
        ]);
        // Read ABA callback JSON.
        $callbackData = json_decode(
            $request->getContent(),
            true
        );

        if (! is_array($callbackData)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid callback data.',
            ], 400);
        }

        // Verify ABA callback signature.
        $receivedSignature = $request->header(
            'X-PayWay-HMAC-SHA512'
        );

        $publicKey = config('services.payway.public_key');

        if (! $receivedSignature || ! $publicKey) {
            return response()->json([
                'success' => false,
                'message' => 'Missing callback signature.',
            ], 401);
        }

        $sortedData = $callbackData;

        ksort($sortedData);

        $hashString = '';

        foreach ($sortedData as $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            }

            $hashString .= (string) $value;
        }

        $expectedSignature = base64_encode(
            hash_hmac(
                'sha512',
                $hashString,
                $publicKey,
                true
            )
        );

        if (! hash_equals(
            $expectedSignature,
            $receivedSignature
        )) {
            Log::warning('Invalid ABA PayWay callback signature.');

            return response()->json([
                'success' => false,
                'message' => 'Invalid callback signature.',
            ], 401);
        }

        $transactionId = $callbackData['tran_id'] ?? null;

        if (! is_string($transactionId) || $transactionId === '') {
            return response()->json([
                'success' => false,
                'message' => 'Transaction ID is missing.',
            ], 400);
        }

        // Find the existing payment.
        $payment = Payment::query()
            ->where('payment_reference', $transactionId)
            ->where('provider', 'ABA PayWay')
            ->with('order')
            ->first();

        if (! $payment || ! $payment->order) {
            return response()->json([
                'success' => false,
                'message' => 'Payment or order not found.',
            ], 404);
        }

        try {
            // Always verify directly with ABA.
            $verificationResponse = $this->payWayService
                ->checkTransaction($transactionId);

            $userId = $payment->order->user_id !== null
                ? (int) $payment->order->user_id
                : null;

            // Reuse your existing payment verification logic.
            $verifiedPayment = $this->paymentService
                ->verifyAndUpdatePayment(
                    $userId,
                    $payment->order_id,
                    $verificationResponse
                );

            if (! $verifiedPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment verification failed.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Callback processed.',
            ]);
        } catch (Throwable $exception) {
            Log::error('ABA PayWay callback processing failed.', [
                'tran_id' => $transactionId,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment verification could not be completed.',
            ], 500);
        }
    }

    
    /**
     * Check payment status for real-time frontend updates.
     */
    
    public function status(string $orderNumber): JsonResponse
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('provider', 'ABA PayWay')
            ->where('method', 'abapay_khqr')
            ->latest('id')
            ->first();

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found.',
            ], 404);
        }

        // Already paid: no need to contact ABA again.
        if (
            $order->payment_status !== 'paid' &&
            $payment->status !== 'paid'
        ) {
            // Prevent checking ABA on every browser poll.
            $cacheKey = 'aba-payment-check:' . $payment->id;

            if (Cache::add($cacheKey, true, now()->addSeconds(10))) {
                try {
                    $verificationResponse = $this->payWayService
                        ->checkTransaction($payment->payment_reference);

                    $userId = $order->user_id !== null
                        ? (int) $order->user_id
                        : null;

                    $this->paymentService->verifyAndUpdatePayment(
                        $userId,
                        $order->id,
                        $verificationResponse
                    );
                } catch (Throwable $exception) {
                    Log::error('Automatic ABA payment verification failed.', [
                        'order_number' => $order->order_number,
                        'payment_reference' => $payment->payment_reference,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        // Read the latest database values after verification.
        $order->refresh();
        $payment->refresh();

        $isPaid = $order->payment_status === 'paid'
            || $payment->status === 'paid';

        return response()->json([
            'success' => true,
            'order_number' => $order->order_number,
            'payment_status' => $isPaid ? 'paid' : 'pending',
            'is_paid' => $isPaid,
            'message' => $isPaid
                ? 'Payment Successful!'
                : 'Waiting for payment.',
        ]);
    }


}
