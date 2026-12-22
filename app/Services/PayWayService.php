<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class PayWayService
{
    /**
     * Create an ABA PayWay KHQR payment.
     */
    public function createPurchase(array $data): array
    {
        $merchantId = config('services.payway.merchant_id');
        $publicKey = config('services.payway.public_key');
        $apiUrl = rtrim(config('services.payway.api_url'), '/');

        if (! $merchantId || ! $publicKey || ! $apiUrl) {
            throw new RuntimeException(
                'ABA PayWay configuration is incomplete.'
            );
        }

        // Use the existing Payment payment_reference.
        $transactionId = $data['tran_id'] ?? null;

        if (! $transactionId || strlen($transactionId) > 20) {
            throw new RuntimeException(
                'A valid payment reference is required. Maximum 20 characters.'
            );
        }

        $reqTime = now('UTC')->format('YmdHis');

        $amount = number_format(
            (float) $data['amount'],
            2,
            '.',
            ''
        );

        // Mobile KHQR integration.
        $paymentOption = 'abapay_khqr_deeplink';

        $type = 'purchase';

        $currency = strtoupper($data['currency'] ?? 'USD');

        // Create the mobile return deeplink.
        $returnDeeplink = $data['return_deeplink'] ?? '';

        if (
            ! $returnDeeplink &&
            ! empty($data['ios_scheme']) &&
            ! empty($data['android_scheme'])
        ) {
            $returnDeeplink = base64_encode(json_encode([
                'ios_scheme' => $data['ios_scheme'],
                'android_scheme' => $data['android_scheme'],
            ], JSON_UNESCAPED_SLASHES));
        }

        // Optional fields.
        $items = $data['items'] ?? '';
        $shipping = number_format((float) ($data['shipping'] ?? 0),2,'.','');
        $firstname = $data['firstname'] ?? '';
        $lastname = $data['lastname'] ?? '';
        $email = $data['email'] ?? '';
        $phone = $data['phone'] ?? '';

        $returnUrl = ! empty($data['return_url'])
            ? base64_encode($data['return_url'])
            : '';

        $cancelUrl = $data['cancel_url'] ?? '';
        $continueSuccessUrl = $data['continue_success_url'] ?? '';

        $customFields = $data['custom_fields'] ?? '';
        $returnParams = $data['return_params'] ?? '';
        $payout = $data['payout'] ?? '';
        $lifetime = $data['lifetime'] ?? '';
        $additionalParams = $data['additional_params'] ?? '';
        $googlePayToken = $data['google_pay_token'] ?? '';
        $skipSuccessPage = $data['skip_success_page'] ?? '';
        $creditNarration = $data['credit_narration'] ?? '';
        $debitNarration = $data['debit_narration'] ?? '';

        // ABA requires this exact field order for HMAC-SHA512.
        $hashString =
            $reqTime .
            $merchantId .
            $transactionId .
            $amount .
            $items .
            $shipping .
            $firstname .
            $lastname .
            $email .
            $phone .
            $type .
            $paymentOption .
            $returnUrl .
            $cancelUrl .
            $continueSuccessUrl .
            $returnDeeplink .
            $currency .
            $customFields .
            $returnParams .
            $payout .
            $lifetime .
            $additionalParams .
            $googlePayToken .
            $skipSuccessPage .
            $creditNarration .
            $debitNarration;

        $hash = base64_encode(
            hash_hmac('sha512', $hashString, $publicKey, true)
        );

        $payload = [
            'req_time' => $reqTime,
            'merchant_id' => $merchantId,
            'tran_id' => $transactionId,
            'amount' => $amount,
            'items' => $items,
            'shipping' => $shipping,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'phone' => $phone,
            'type' => $type,
            'payment_option' => $paymentOption,
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'continue_success_url' => $continueSuccessUrl,
            'return_deeplink' => $returnDeeplink,
            'currency' => $currency,
            'custom_fields' => $customFields,
            'return_params' => $returnParams,
            'payout' => $payout,
            'lifetime' => $lifetime,
            'additional_params' => $additionalParams,
            'google_pay_token' => $googlePayToken,
            'skip_success_page' => $skipSuccessPage,
            'credit_narration' => $creditNarration,
            'debit_narration' => $debitNarration,
            'hash' => $hash,
        ];
        Log::info('ABA KHQR PURCHASE AMOUNT CHECK', [
            'transaction_id' => $transactionId,
            'amount_sent' => $amount,
            'shipping_sent' => $shipping,
            'expected_total' => (float) $amount + (float) $shipping,
            'currency' => $currency,
            'payment_option' => $paymentOption,
        ]);

        $response = Http::asMultipart()
            ->timeout(30)
            ->post(
                $apiUrl . '/api/payment-gateway/v1/payments/purchase',
                $payload
            );

        if (! $response->successful()) {
            Log::error('ABA Purchase API response', [
                'http_status' => $response->status(),
                'response_body' => $response->body(),
            ]);

            throw new RuntimeException(
                'ABA PayWay request failed. HTTP status: '
                . $response->status()
            );
        }

        return $response->json() ?? [];
    }

    /**
     * Verify an ABA PayWay transaction.
     */
    public function checkTransaction(string $transactionId): array
    {
        $merchantId = config('services.payway.merchant_id');
        $publicKey = config('services.payway.public_key');
        $apiUrl = rtrim(config('services.payway.api_url'), '/');

        if (! $merchantId || ! $publicKey || ! $apiUrl) {
            throw new RuntimeException(
                'ABA PayWay configuration is incomplete.'
            );
        }

        $reqTime = now('UTC')->format('YmdHis');

        $hashString = $reqTime . $merchantId . $transactionId;

        $hash = base64_encode(
            hash_hmac(
                'sha512',
                $hashString,
                $publicKey,
                true
            )
        );

        $payload = [
            'req_time' => $reqTime,
            'merchant_id' => $merchantId,
            'tran_id' => $transactionId,
            'hash' => $hash,
        ];

        $response = Http::asJson()
            ->timeout(30)
            ->post(
                $apiUrl . '/api/payment-gateway/v1/payments/check-transaction-2',
                $payload
            );

        if (! $response->successful()) {
            throw new RuntimeException(
                'ABA PayWay request failed. HTTP status: '
                . $response->status()
                . ' Response: '
                . mb_substr($response->body(), 0, 1000)
            );
        }

        $result = $response->json();

        if (! is_array($result)) {
            throw new RuntimeException(
                'Invalid transaction verification response from ABA.'
            );
        }

        return $result;
    }


    /**
     * Prepare ABA PayWay hosted credit/debit card checkout.
     *
     * The customer's browser will submit these fields directly to ABA.
     */
    public function createCardCheckoutPayload(array $data): array
    {
        $merchantId = config('services.payway.merchant_id');
        $publicKey = config('services.payway.public_key');
        $apiUrl = rtrim(config('services.payway.api_url'), '/');

        if (! $merchantId || ! $publicKey || ! $apiUrl) {
            throw new RuntimeException(
                'ABA PayWay configuration is incomplete.'
            );
        }

        $transactionId = $data['tran_id'] ?? null;

        if (! $transactionId || strlen($transactionId) > 20) {
            throw new RuntimeException(
                'A valid payment reference is required. Maximum 20 characters.'
            );
        }

        $reqTime = now('UTC')->format('YmdHis');

        $amount = number_format(
            (float) $data['amount'],
            2,
            '.',
            ''
        );

        $type = 'purchase';
        $paymentOption = 'cards';
        $currency = strtoupper($data['currency'] ?? 'USD');

        $items = $data['items'] ?? '';

        $shipping = number_format(
            (float) ($data['shipping'] ?? 0),
            2,
            '.',
            ''
        );

        $firstname = $data['firstname'] ?? '';
        $lastname = $data['lastname'] ?? '';
        $email = $data['email'] ?? '';
        $phone = $data['phone'] ?? '';

        // Callback URL must be supplied by CheckoutController.
        $returnUrl = ! empty($data['return_url'])
            ? base64_encode($data['return_url'])
            : '';

        $cancelUrl = $data['cancel_url'] ?? '';
        $continueSuccessUrl = $data['continue_success_url'] ?? '';

        $returnDeeplink = '';
        $customFields = $data['custom_fields'] ?? '';
        $returnParams = $data['return_params'] ?? '';
        $payout = $data['payout'] ?? '';
        $lifetime = $data['lifetime'] ?? '';
        $additionalParams = $data['additional_params'] ?? '';
        $googlePayToken = '';
        $skipSuccessPage = $data['skip_success_page'] ?? '';
        $creditNarration = $data['credit_narration'] ?? '';
        $debitNarration = $data['debit_narration'] ?? '';

        // ABA PayWay HMAC SHA512 field order.
        $hashString =
            $reqTime .
            $merchantId .
            $transactionId .
            $amount .
            $items .
            $shipping .
            $firstname .
            $lastname .
            $email .
            $phone .
            $type .
            $paymentOption .
            $returnUrl .
            $cancelUrl .
            $continueSuccessUrl .
            $returnDeeplink .
            $currency .
            $customFields .
            $returnParams .
            $payout .
            $lifetime .
            $additionalParams .
            $googlePayToken .
            $skipSuccessPage .
            $creditNarration .
            $debitNarration;

        $hash = base64_encode(
            hash_hmac(
                'sha512',
                $hashString,
                $publicKey,
                true
            )
        );

        return [
            'action_url' => $apiUrl .
                '/api/payment-gateway/v1/payments/purchase',

            'fields' => [
                'req_time' => $reqTime,
                'merchant_id' => $merchantId,
                'tran_id' => $transactionId,
                'amount' => $amount,
                'items' => $items,
                'shipping' => $shipping,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'phone' => $phone,
                'type' => $type,
                'payment_option' => $paymentOption,
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
                'continue_success_url' => $continueSuccessUrl,
                'return_deeplink' => $returnDeeplink,
                'currency' => $currency,
                'custom_fields' => $customFields,
                'return_params' => $returnParams,
                'payout' => $payout,
                'lifetime' => $lifetime,
                'additional_params' => $additionalParams,
                'google_pay_token' => $googlePayToken,
                'skip_success_page' => $skipSuccessPage,
                'credit_narration' => $creditNarration,
                'debit_narration' => $debitNarration,
                'view_type' => 'hosted_view',
                'payment_gate' => 0,
                'hash' => $hash,
            ],
        ];
    }

}
