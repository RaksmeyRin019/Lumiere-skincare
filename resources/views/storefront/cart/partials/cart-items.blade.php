<div>

    <div class="mb-6 flex items-center justify-between border-b border-[#E8E7DF] pb-5">
        <div>
            <h2 class="font-serif text-2xl text-[#30382F]">
                Your Items
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Review and update your selection.
            </p>
        </div>

        <span class="bg-[#EEF0E9] px-4 py-2 text-xs font-medium text-[#526B55]">
            {{ $cartItems->sum('quantity') }}
            {{ $cartItems->sum('quantity') === 1 ? 'Item' : 'Items' }}
        </span>
    </div>

    <div class="divide-y divide-[#EAE8E1]">

        @foreach($cartItems as $item)

            @if($item->product)

                @include('storefront.cart.partials.cart-item', [
                    'item' => $item,
                ])

            @else

                <div class="py-5 text-sm text-red-600">
                    A product in your cart is no longer available.
                </div>

            @endif

        @endforeach

    </div>

    <a href="{{ route('storefront.shop') }}"
       class="mt-7 inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.12em] text-[#526B55] transition hover:text-[#30382F]">
        <span aria-hidden="true">←</span>
        Continue Shopping
    </a>

</div>