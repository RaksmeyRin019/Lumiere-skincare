
@extends('layouts.storefront')

@section('title', 'Order Details | Lumiere Skincare')

@section('content')

<section class="min-h-screen bg-[#F8F7F3] py-12 md:py-16">
    <div class="mx-auto max-w-5xl px-5 lg:px-8">

        {{-- Back Navigation --}}
        <a href="{{ route('storefront.orders') }}"
           class="text-xs uppercase tracking-widest text-[#354A3D] hover:underline">
            ← Back to My Orders
        </a>

        {{-- Page Header --}}
        <div class="mb-10 mt-8">
            <p class="text-xs uppercase tracking-[0.25em] text-[#8A8D80]">
                Your Purchase
            </p>

            <h1 class="mt-3 font-serif text-4xl text-[#292D28]">
                Order Details
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Order #{{ $order->order_number }}
            </p>
        </div>

        {{-- Order Status --}}
        <div class="mb-8 bg-white p-6 md:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>
                    <p class="text-xs text-gray-400">
                        Order Status
                    </p>

                    <div class="mt-3">
                        @include('storefront.orders.partials.order-status', [
                            'status' => $order->status,
                        ])
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-400">
                        Order Date
                    </p>

                    <p class="mt-2 text-sm text-[#292D28]">
                        {{ optional($order->placed_at ?? $order->created_at)->format('d F Y, h:i A') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Ordered Products --}}
        <div class="mb-8 bg-white p-6 md:p-8">

            <h2 class="font-serif text-2xl text-[#292D28]">
                Ordered Products
            </h2>

            <div class="mt-6 divide-y divide-[#E5E3DC]">

                @foreach ($order->items as $item)

                    <div class="flex flex-wrap items-center justify-between gap-4 py-5">

                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-[#292D28]">
                                {{ $item->product_name }}
                            </h3>

                            @if ($item->product_sku)
                                <p class="mt-1 text-xs text-gray-400">
                                    SKU: {{ $item->product_sku }}
                                </p>
                            @endif

                            <p class="mt-2 text-xs text-gray-500">
                                Quantity: {{ $item->quantity }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Unit Price: ${{ number_format($item->unit_price, 2) }}
                            </p>
                        </div>

                        <p class="text-sm font-semibold text-[#354A3D]">
                            ${{ number_format($item->line_total, 2) }}
                        </p>

                    </div>

                @endforeach

            </div>
        </div>

        {{-- Shipping Information --}}
        <div class="mb-8 bg-white p-6 md:p-8">

            <h2 class="font-serif text-2xl text-[#292D28]">
                Shipping Information
            </h2>

            <div class="mt-6 space-y-3 text-sm">

                <p>
                    <span class="text-gray-500">Recipient:</span>
                    {{ $order->customer_name }}
                </p>

                <p>
                    <span class="text-gray-500">Phone:</span>
                    {{ $order->customer_phone }}
                </p>

                <p>
                    <span class="text-gray-500">Address:</span>
                    {{ $order->shipping_address }}
                </p>

                <p>
                    <span class="text-gray-500">City:</span>
                    {{ $order->shipping_city ?? '-' }}
                </p>

                <p>
                    <span class="text-gray-500">Province:</span>
                    {{ $order->shipping_province ?? '-' }}
                </p>

                <p>
                    <span class="text-gray-500">Postal Code:</span>
                    {{ $order->shipping_postal_code ?? '-' }}
                </p>

                <p>
                    <span class="text-gray-500">Country:</span>
                    {{ $order->shipping_country }}
                </p>

                @if ($order->customer_note)
                    <div class="border-t border-[#E5E3DC] pt-4">
                        <p class="text-gray-500">
                            Delivery Notes
                        </p>

                        <p class="mt-2">
                            {{ $order->customer_note }}
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- Payment and Order Summary --}}
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2">

            {{-- Payment Information --}}
            <div class="bg-white p-6 md:p-8">

                <h2 class="font-serif text-2xl text-[#292D28]">
                    Payment Information
                </h2>

                <div class="mt-6 space-y-4 text-sm">

                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">
                            Payment Method
                        </span>

                        <span class="text-right">
                            @switch($order->payment_method)

                                @case('cash_on_delivery')
                                    Cash on Delivery
                                    @break

                                @case('bank_transfer')
                                    Bank Transfer
                                    @break

                                @default
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Not specified')) }}

                            @endswitch
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">
                            Payment Status
                        </span>

                        <span class="capitalize">
                            {{ str_replace('_', ' ', $order->payment_status) }}
                        </span>
                    </div>

                    @foreach ($order->payments as $payment)

                        <div class="border-t border-[#E5E3DC] pt-3">

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-500">
                                    Payment Reference
                                </span>

                                <span class="break-all text-right">
                                    {{ $payment->payment_reference ?? '-' }}
                                </span>
                            </div>

                            <div class="mt-3 flex justify-between gap-3">
                                <span class="text-gray-500">
                                    Payment Amount
                                </span>

                                <span>
                                    ${{ number_format((float) $payment->amount + (float) $order->shipping_fee, 2) }}
                                </span>
                            </div>

                            <div class="mt-3 flex justify-between gap-3">
                                <span class="text-gray-500">
                                    Payment Status
                                </span>

                                <span class="capitalize">
                                    {{ str_replace('_', ' ', $payment->status) }}
                                </span>
                            </div>

                        </div>

                    @endforeach

                </div>
            </div>

            {{-- Order Summary --}}
            <div class="bg-white p-6 md:p-8">

                <h2 class="font-serif text-2xl text-[#292D28]">
                    Order Summary
                </h2>

                <div class="mt-6 space-y-4 text-sm">

                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Discount</span>
                        <span>-${{ number_format($order->discount_total, 2) }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Shipping</span>
                        <span>${{ number_format($order->shipping_fee, 2) }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Tax</span>
                        <span>${{ number_format($order->tax_total, 2) }}</span>
                    </div>

                    <div class="flex justify-between border-t border-[#E5E3DC] pt-5">
                        <span class="font-medium">Total</span>

                        <span class="text-xl font-semibold text-[#354A3D]">
                            ${{ number_format($order->total, 2) }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

        {{-- Continue Shopping --}}
        <div class="mt-8 text-center">
            <a href="{{ route('storefront.shop') }}"
               class="inline-block bg-[#354A3D] px-8 py-4 text-xs uppercase tracking-widest text-white transition hover:bg-[#26372D]">
                Continue Shopping
            </a>
        </div>

    </div>
</section>

@endsection
