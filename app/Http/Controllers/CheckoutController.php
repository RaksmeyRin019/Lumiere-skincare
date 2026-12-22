<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Services\PayWayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{

    public function __construct(
        protected PayWayService $payWayService
    ) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->getActiveCart();

        if (! $cart) {
            return redirect()
                ->route('storefront.cart')
                ->with('error', 'Your cart is empty.');
        }

        $cartItems = $cart->items()
            ->with('product.brand')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('storefront.cart')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->product->discount_price
                ?? $item->product->price;

            return (float) $price * $item->quantity;
        });

        $shippingMethods = ShippingMethod::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $addresses = collect();
        $defaultAddress = null;

        if (auth()->check()) {
            $addresses = Address::query()
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

            $defaultAddress = $addresses->firstWhere('is_default', true);
        }

        return view('storefront.checkout.index', compact(
            'cartItems',
            'subtotal',
            'shippingMethods',
            'addresses',
            'defaultAddress'
        ));
    }

    
    public function store(Request $request,PayWayService $payWayService): RedirectResponse|View 
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],

            'saved_address_id' => auth()->check()
                ? [
                    'nullable',
                    'integer',
                    Rule::exists('addresses', 'id')
                        ->where(fn ($query) =>
                            $query->where('user_id', auth()->id())
                        ),
                ]
                : ['prohibited'],

            'address_line_1' => [
                'required_without:saved_address_id',
                'nullable',
                'string',
                'max:255',
            ],

            'address_line_2' => ['nullable', 'string', 'max:255'],

            'city' => [
                'required_without:saved_address_id',
                'nullable',
                'string',
                'max:255',
            ],

            'province' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:30'],

            'country' => [
                'required_without:saved_address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'customer_note' => ['nullable', 'string', 'max:2000'],

            'shipping_method_id' => [
                'required',
                'integer',
                'exists:shipping_methods,id',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'cash_on_delivery',
                    'bank_transfer',
                    'aba_payway_khqr',
                    'aba_payway_card',
                ]),
            ],
        ]);

        $orderNumber = DB::transaction(function () use ($validated) {

            $cart = $this->getActiveCart();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            $cart = Cart::query()
                ->whereKey($cart->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is unavailable.',
                ]);
            }

            $cartItems = $cart->items()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            $shippingMethod = ShippingMethod::query()
                ->whereKey($validated['shipping_method_id'])
                ->where('is_active', true)
                ->first();

            if (! $shippingMethod) {
                throw ValidationException::withMessages([
                    'shipping_method_id' =>
                        'The selected delivery method is unavailable.',
                ]);
            }

            $customerName = trim(
                $validated['first_name'] . ' ' . $validated['last_name']
            );

            $subtotal = 0;
            $orderItems = [];

            foreach ($cartItems as $cartItem) {

                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is unavailable.',
                    ]);
                }

                if ($product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' =>
                            "Only {$product->stock} unit(s) of {$product->name} are available.",
                    ]);
                }

                $unitPrice = (float) (
                    $product->discount_price ?? $product->price
                );

                $lineTotal = $unitPrice * $cartItem->quantity;

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $shippingFee = (float) $shippingMethod->price;
            $total = $subtotal + $shippingFee;

            $address = null;

            if (auth()->check()) {

                if (! empty($validated['saved_address_id'])) {

                    $address = Address::query()
                        ->where('user_id', auth()->id())
                        ->whereKey($validated['saved_address_id'])
                        ->firstOrFail();

                } else {

                    $address = Address::create([
                        'user_id' => auth()->id(),
                        'label' => 'Checkout Address',
                        'recipient_name' => $customerName,
                        'phone' => $validated['phone'],
                        'address_line_1' => $validated['address_line_1'],
                        'address_line_2' =>
                            $validated['address_line_2'] ?? null,
                        'city' => $validated['city'],
                        'province' => $validated['province'] ?? null,
                        'postal_code' => $validated['postal_code'] ?? null,
                        'country' => $validated['country'],
                        'is_default' => false,
                    ]);
                }
            }

            $shippingAddressLine1 = $address
                ? $address->address_line_1
                : $validated['address_line_1'];

            $shippingAddressLine2 = $address
                ? $address->address_line_2
                : ($validated['address_line_2'] ?? null);

            $shippingCity = $address
                ? $address->city
                : $validated['city'];

            $shippingProvince = $address
                ? $address->province
                : ($validated['province'] ?? null);

            $shippingPostalCode = $address
                ? $address->postal_code
                : ($validated['postal_code'] ?? null);

            $shippingCountry = $address
                ? $address->country
                : $validated['country'];

            $orderNumber = 'LM-' . Str::upper(Str::random(8));

            $order = Order::create([
                'user_id' => auth()->id(),
                'address_id' => $address?->id,
                'order_number' => $orderNumber,
                'customer_name' => $customerName,
                'customer_email' => $validated['email'] ?? null,
                'customer_phone' => $validated['phone'],
                'shipping_address' => trim(
                    $shippingAddressLine1 . ' ' .
                    ($shippingAddressLine2 ?? '')
                ),
                'shipping_city' => $shippingCity,
                'shipping_province' => $shippingProvince,
                'shipping_postal_code' => $shippingPostalCode,
                'shipping_country' => $shippingCountry,
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'shipping_fee' => $shippingFee,
                'tax_total' => 0,
                'total' => $total,
                'currency' => 'USD',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $validated['payment_method'],
                'customer_note' => $validated['customer_note'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($orderItems as $item) {

                $product = $item['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $isAbaPayment = in_array(
                $validated['payment_method'],
                ['aba_payway_khqr', 'aba_payway_card'],
                true
            );

            $paymentMethod = match ($validated['payment_method']) {
                'aba_payway_khqr' => 'abapay_khqr',
                'aba_payway_card' => 'cards',
                default => $validated['payment_method'],
            };

            $order->payments()->create([
                'payment_reference' => $orderNumber,
                'provider' => $isAbaPayment ? 'ABA PayWay' : null,
                'method' => $paymentMethod,
                'amount' => $total,
                'currency' => 'USD',
                'status' => 'pending',
            ]);

            $cart->items()->delete();

            return $orderNumber;
        });

        session()->put('last_order_number', $orderNumber);

        Log::info('Checkout payment method selected', [
            'payment_method' => $validated['payment_method'],
            'order_number' => $orderNumber,
        ]);

        /*
        |--------------------------------------------------------------------------
        | ABA Credit / Debit Card
        |--------------------------------------------------------------------------
        */

        if ($validated['payment_method'] === 'aba_payway_card') {

            $order = Order::query()
                ->with('payments')
                ->where('order_number', $orderNumber)
                ->firstOrFail();

            $payment = $order->payments()
                ->where('method', 'cards')
                ->firstOrFail();

            $nameParts = preg_split(
                '/\s+/',
                trim($order->customer_name),
                2
            );

            try {

                Log::info('ABA CARD branch reached', [
                    'order_number' => $orderNumber,
                    'payment_method' => $payment->method,
                ]);

                
                $cardCheckout = $payWayService->createCardCheckoutPayload([
                    'tran_id' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,

                    'firstname' => $nameParts[0] ?? 'Customer',
                    'lastname' => $nameParts[1] ?? '',
                    'email' => $order->customer_email ?? '',
                    'phone' => $order->customer_phone,
                    'shipping' => $order->shipping_fee,

                    // ABA payment callback URL
                    'return_url' => route('payway.callback'),

                    'cancel_url' => route(
                        'storefront.order-success',
                        ['orderNumber' => $orderNumber]
                    ),

                    'continue_success_url' => route(
                        'storefront.order-success',
                        ['orderNumber' => $orderNumber]
                    ),
                ]);

                Log::info('ABA CALLBACK URL CHECK', [
                    'return_url' => base64_decode(
                        $cardCheckout['fields']['return_url'] ?? '',
                        true
                    ),
                ]);
                
                Log::info('ABA CARD payload generated', [
                    'order_number' => $orderNumber,
                    'action_url' => $cardCheckout['action_url'],
                    'payment_option' =>
                        $cardCheckout['fields']['payment_option'] ?? null,
                ]);

                return view(
                    'storefront.payment.card',
                    compact('cardCheckout')
                );

            } catch (\Throwable $e) {

                Log::error('ABA card payment failed.', [
                    'order_number' => $orderNumber,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('storefront.order-success', [
                        'orderNumber' => $orderNumber,
                    ])
                    ->with('error', 'Unable to start ABA card payment.');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ABA KHQR
        |--------------------------------------------------------------------------
        */

        if ($validated['payment_method'] === 'aba_payway_khqr') {

            $order = Order::query()
                ->with('payments')
                ->where('order_number', $orderNumber)
                ->firstOrFail();

            $payment = $order->payments()
                ->where('method', 'abapay_khqr')
                ->firstOrFail();

            $nameParts = preg_split(
                '/\s+/',
                trim($order->customer_name),
                2
            );

            try {

                $purchaseAmount = (float) $order->total
                    - (float) $order->shipping_fee;

                $purchase = $payWayService->createPurchase([
                    'tran_id' => $payment->payment_reference,
                    'amount' => $purchaseAmount,
                    'currency' => $payment->currency,
                    'firstname' => $nameParts[0] ?? 'Customer',
                    'lastname' => $nameParts[1] ?? '',
                    'email' => $order->customer_email ?? '',
                    'phone' => $order->customer_phone,
                    'shipping' => $order->shipping_fee,
                ]);

                Log::info('ABA KHQR PURCHASE RESPONSE', [
                    'order_number' => $orderNumber,
                    'response' => $purchase,
                ]);

                $payment->update([
                    'gateway_response' => $purchase,
                ]);

                return redirect()->route(
                    'storefront.payment.show',
                    ['orderNumber' => $orderNumber]
                );

            } catch (\Throwable $e) {

                Log::error('ABA KHQR payment failed.', [
                    'order_number' => $orderNumber,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('storefront.order-success', [
                        'orderNumber' => $orderNumber,
                    ])
                    ->with('error', 'Unable to create ABA KHQR payment.');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Cash on Delivery / Bank Transfer
        |--------------------------------------------------------------------------
        */

        return redirect()->route(
            'storefront.order-success',
            ['orderNumber' => $orderNumber]
        );
    }


    public function success(string $orderNumber): View
    {
        $order = Order::query()
            ->with(['items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Customers can only view their own orders.
        if ($order->user_id !== null) {
            abort_unless(
                auth()->check() &&
                (int) $order->user_id === (int) auth()->id(),
                403
            );
        } else {
            abort_unless(
                session('last_order_number') === $order->order_number,
                403
            );
        }

        return view('storefront.order-success', compact('order'));
    }

    private function getActiveCart(): ?Cart
    {
        if (auth()->check()) {
            return Cart::query()
                ->where('user_id', auth()->id())
                ->where('status', 'active')
                ->latest()
                ->first();
        }

        return Cart::query()
            ->where('session_id', session()->getId())
            ->whereNull('user_id')
            ->where('status', 'active')
            ->latest()
            ->first();
    }

    public function showPayment(string $orderNumber)
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Check order ownership.
        if (auth()->check()) {
            abort_unless(
                (int) $order->user_id === (int) auth()->id(),
                403
            );
        } else {
            abort_unless(
                session('last_order_number') === $order->order_number,
                403
            );
        }

        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('method', 'abapay_khqr')
            ->latest()
            ->firstOrFail();

        $gatewayResponse = $payment->gateway_response ?? [];

        // Support both a direct purchase response and a nested purchase response.
        $purchase = $gatewayResponse['purchase'] ?? $gatewayResponse;

        if (
            ($purchase['status']['code'] ?? null) !== '00' ||
            empty($purchase['qrImage']) ||
            empty($purchase['qrString'])
        ) {
            return redirect()
                ->route('storefront.order-success', $order->order_number)
                ->with('error', 'ABA payment information is not available.');
        }

        return view('storefront.payment.aba', compact(
            'order',
            'payment',
            'purchase'
        ));
    }

    public function verifyPayment(string $orderNumber)
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Check order ownership.
        if (auth()->check()) {
            abort_unless(
                (int) $order->user_id === (int) auth()->id(),
                403
            );
        } else {
            abort_unless(
                session('last_order_number') === $order->order_number,
                403
            );
        }

        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('method', 'abapay_khqr')
            ->latest()
            ->firstOrFail();

        if ($payment->status === 'paid') {
            return redirect()
                ->route('storefront.order-success', $order->order_number)
                ->with('success', 'Your payment has already been confirmed.');
        }

        try {
            // Ask ABA to check the transaction.
            $abaResponse = $this->payWayService->checkTransaction(
                $payment->payment_reference
            );

            $paymentStatus = strtoupper(
                $abaResponse['data']['payment_status'] ?? ''
            );

            $isApproved =
                (string) ($abaResponse['status']['code'] ?? '') === '00'
                && (int) ($abaResponse['data']['payment_status_code'] ?? -1) === 0
                && $paymentStatus === 'APPROVED';

            DB::transaction(function () use (
                $payment,
                $order,
                $abaResponse,
                $isApproved
            ) {
                $lockedPayment = Payment::query()
                    ->whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder = Order::query()
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Preserve the original QR purchase response.
                $gatewayResponse = $lockedPayment->gateway_response ?? [];

                $gatewayResponse['verification'] = $abaResponse;

                if ($isApproved) {
                    $abaAmount = (float) (
                        $abaResponse['data']['total_amount'] ?? 0
                    );

                    $abaCurrency = strtoupper(
                        $abaResponse['data']['payment_currency'] ?? ''
                    );

                    $expectedAmount = (float) $lockedPayment->amount - (float) $lockedOrder->shipping_fee;
                    $expectedCurrency = strtoupper($lockedPayment->currency);

                    // Verify the amount and currency before marking paid.
                    if (
                        abs($abaAmount - $expectedAmount) > 0.01 ||
                        $abaCurrency !== $expectedCurrency
                    ) {
                        throw new \RuntimeException(
                            'ABA payment amount or currency does not match the order.'
                        );
                    }

                    $lockedPayment->status = 'paid';
                    $lockedPayment->transaction_id =
                        $abaResponse['status']['tran_id']
                        ?? $lockedPayment->payment_reference;
                    $lockedPayment->paid_at = now();
                    $lockedOrder->payment_status = 'paid';
                }

                $lockedPayment->gateway_response = $gatewayResponse;
                $lockedPayment->save();

                if ($isApproved) {
                    $lockedOrder->save();
                }
            });

            if ($isApproved) {
                return redirect()
                    ->route('storefront.order-success', $order->order_number)
                    ->with('success', 'Your ABA payment was successful!');
            }

            if ($paymentStatus === 'PENDING') {
                return back()->with(
                    'info',
                    'Your payment is still pending. Please complete the payment and check again.'
                );
            }

            return back()->with(
                'error',
                'ABA has not confirmed your payment. Please check the payment status again.'
            );

        } catch (Throwable $e) {
            Log::error('ABA storefront payment verification failed.', [
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Unable to verify your payment right now. Please try again.'
            );
        }
    }

    public function uploadBankTransferReceipt(
        Request $request,
        string $orderNumber
    ) {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Check customer ownership.
        if (auth()->check()) {
            abort_unless(
                (int) $order->user_id === (int) auth()->id(),
                403
            );
        } else {
            abort_unless(
                session('last_order_number') === $order->order_number,
                403
            );
        }

        // Only allow Bank Transfer orders.
        abort_unless(
            $order->payment_method === 'bank_transfer',
            403
        );

        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('method', 'bank_transfer')
            ->latest()
            ->firstOrFail();

        // Do not accept receipts for completed payments.
        if ($payment->status === 'paid') {
            return back()->with(
                'error',
                'This payment has already been confirmed.'
            );
        }

        $validated = $request->validate([
            'receipt' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        // Store receipt privately.
        $newPath = Storage::disk('local')->putFile(
            'payment-receipts',
            $request->file('receipt')
        );

        $oldPath = $payment->receipt_path;

        $payment->update([
            'receipt_path' => $newPath,
            'receipt_submitted_at' => now(),
            'rejection_reason' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        // Delete the previous receipt after successful replacement.
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('storefront.order-success', $order->order_number)
            ->with(
                'success',
                'Your payment receipt was submitted successfully. Please wait for admin verification.'
            );
    }
}
