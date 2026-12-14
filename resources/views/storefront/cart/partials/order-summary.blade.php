<aside class="h-fit border border-[#E7E6DE] bg-[#F7F6F1] p-6 sm:p-8 lg:sticky lg:top-8">

    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
        Your Order
    </p>

    <h2 class="mt-3 font-serif text-2xl text-[#30382F]">
        Order Summary
    </h2>

    <div class="mt-8 space-y-5 text-sm">

        <div class="flex justify-between text-gray-600">
            <span>Subtotal</span>

            <span class="font-medium text-[#30382F]">
                ${{ number_format($subtotal, 2) }}
            </span>
        </div>

        <div class="flex justify-between gap-4 text-gray-600">
            <span>Shipping</span>

            <span class="text-right text-xs text-gray-500">
                Calculated at checkout
            </span>
        </div>

        <div class="border-t border-[#DDDDD4] pt-5">

            <div class="flex items-center justify-between gap-4">
                <span class="font-semibold text-[#30382F]">
                    Estimated Total
                </span>

                <span class="text-xl font-semibold text-[#30382F]">
                    ${{ number_format($subtotal, 2) }}
                </span>
            </div>

            <p class="mt-3 text-xs leading-6 text-gray-500">
                Shipping fees and applicable discounts
                will be calculated at checkout.
            </p>

        </div>

    </div>

    <a href="{{ route('storefront.checkout') }}"
       class="mt-8 flex w-full items-center justify-center gap-3 bg-[#30382F] px-5 py-4 text-xs font-semibold uppercase tracking-[0.15em] text-white transition duration-300 hover:bg-[#526B55]">
        Proceed to Checkout
        <span aria-hidden="true">→</span>
    </a>

    <div class="mt-6 flex items-center justify-center gap-2 border-t border-[#DDDDD4] pt-5 text-xs text-gray-500">

        <svg class="h-4 w-4 text-[#82917C]"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
                d="M12 3 4.5 6v5c0 4.5 3.2 8 7.5 10 4.3-2 7.5-5.5 7.5-10V6L12 3Z"
            />
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
                d="m9 12 2 2 4-4"
            />
        </svg>

        Secure Shopping Experience

    </div>

</aside>