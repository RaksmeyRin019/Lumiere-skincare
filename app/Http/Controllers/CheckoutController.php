<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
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

    public function store(Request $request): RedirectResponse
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
                    ->where(fn ($query) => $query->where('user_id', auth()->id())),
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

            // Lock the cart while creating the order.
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

            // Recheck current prices and stock on the server.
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
                        'cart' => "Only {$product->stock} unit(s) of {$product->name} are available.",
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

            // Save the shipping address for logged-in customers.
            $address = null;

            if (auth()->check()) {

                if (! empty($validated['saved_address_id'])) {

                    // Use an existing address belonging to this customer.
                    $address = Address::query()
                        ->where('user_id', auth()->id())
                        ->whereKey($validated['saved_address_id'])
                        ->firstOrFail();

                } else {

                    // Save a new address to the customer's Address Book.
                    $address = Address::create([
                        'user_id' => auth()->id(),
                        'label' => 'Checkout Address',
                        'recipient_name' => $customerName,
                        'phone' => $validated['phone'],
                        'address_line_1' => $validated['address_line_1'],
                        'address_line_2' => $validated['address_line_2'] ?? null,
                        'city' => $validated['city'],
                        'province' => $validated['province'] ?? null,
                        'postal_code' => $validated['postal_code'] ?? null,
                        'country' => $validated['country'],
                        'is_default' => false,
                    ]);
                }
            }

            // Use the selected address or manually entered guest address.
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

                // Reduce stock after successful validation.
                $product->decrement('stock', $item['quantity']);
            }

            // Create the initial payment record.
            $order->payments()->create([
                'payment_reference' => $orderNumber,
                'provider' => null,
                'method' => $validated['payment_method'],
                'amount' => $total,
                'currency' => 'USD',
                'status' => 'pending',
            ]);

            // Clear the cart only after the order is created.
            $cart->items()->delete();

            return $orderNumber;
        });

        // Remember the last order for guest confirmation access.
        session()->put('last_order_number', $orderNumber);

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
}
