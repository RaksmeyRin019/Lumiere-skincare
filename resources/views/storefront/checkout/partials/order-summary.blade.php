
<aside class="border border-[#EAE8E1] bg-white p-6 sm:p-8 lg:sticky lg:top-8">

    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
        Your Order
    </p>

    <h2 class="mt-3 font-serif text-2xl text-[#30382F]">
        Order Summary
    </h2>

    <div class="mt-6 space-y-5 border-b border-[#E5E3DC] pb-6">

        @foreach ($cartItems as $item)

            @php
                $product = $item->product;
                $price = $product->discount_price ?? $product->price;
            @endphp

            <div class="flex gap-4">

                <div class="h-20 w-16 shrink-0 overflow-hidden bg-[#EEECE5]">
                    @if ($product->thumbnail)
                        <img
                            src="{{ asset('storage/' . $product->thumbnail) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                        >
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-medium text-[#30382F]">
                        {{ $product->name }}
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Quantity: {{ $item->quantity }}
                    </p>
                </div>

                <p class="shrink-0 text-sm font-medium text-[#30382F]">
                    ${{ number_format($price * $item->quantity, 2) }}
                </p>

            </div>

        @endforeach

    </div>

    <div class="mt-6 space-y-4 text-sm">

        <div class="flex justify-between">
            <span class="text-gray-500">Subtotal</span>

            <span class="font-medium text-[#30382F]">
                ${{ number_format($subtotal, 2) }}
            </span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-500">Shipping</span>

            <span class="font-medium text-[#30382F]">
                $<span x-text="shippingFee.toFixed(2)"></span>
            </span>
        </div>

    </div>

    <div class="mt-6 flex items-center justify-between border-t border-[#E5E3DC] pt-6">

        <span class="font-semibold text-[#30382F]">
            Total
        </span>

        <span class="text-xl font-semibold text-[#526B55]">
            $<span x-text="total.toFixed(2)"></span>
        </span>

    </div>

    @include('storefront.checkout.partials.checkout-actions')

</aside>
