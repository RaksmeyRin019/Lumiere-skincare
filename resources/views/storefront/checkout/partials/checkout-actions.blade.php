
<button
    type="submit"
    @disabled($shippingMethods->isEmpty())
    class="mt-8 flex w-full items-center justify-center gap-3 bg-[#30382F] px-5 py-4 text-xs font-semibold uppercase tracking-[0.15em] text-white transition duration-300 hover:bg-[#526B55] disabled:cursor-not-allowed disabled:opacity-50"
>
    Place Order
    <span aria-hidden="true">→</span>
</button>

<p class="mt-4 text-center text-xs leading-6 text-gray-400">
    By placing your order, you agree to our terms and conditions.
</p>

<a href="{{ route('storefront.cart') }}"
   class="mt-5 block text-center text-xs text-gray-500 underline underline-offset-4 transition hover:text-[#30382F]">
    Return to Cart
</a>

<div class="mt-6 flex items-center justify-center gap-2 border-t border-[#E5E3DC] pt-5 text-xs text-gray-500">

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
