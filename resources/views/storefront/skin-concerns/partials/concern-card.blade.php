
<a
    href="{{ route('storefront.shop', ['skin_type' => $concern->id]) }}"
    class="group flex h-full flex-col border border-[#EAE7DF] bg-white p-7 transition duration-300 hover:border-[#82917C] hover:shadow-sm sm:p-8"
>

    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-[#F1F2EC] transition duration-300 group-hover:bg-[#E7EAE0]">

        <span class="font-serif text-2xl text-[#82917C]">
            {{ strtoupper(substr($concern->name, 0, 1)) }}
        </span>

    </div>

    <h3 class="font-serif text-2xl text-[#30382F] transition-colors group-hover:text-[#82917C]">
        {{ $concern->name }}
    </h3>

    @if ($concern->description)

        <p class="mt-3 flex-1 text-sm leading-7 text-gray-500">
            {{ $concern->description }}
        </p>

    @else

        <div class="flex-1"></div>

    @endif

    <div class="mt-6 flex items-center justify-between border-t border-[#EAE7DF] pt-5">

        <span class="text-xs font-medium uppercase tracking-wider text-[#82917C]">
            {{ $concern->products_count }}
            {{ $concern->products_count === 1 ? 'Product' : 'Products' }}
        </span>

        <span
            aria-hidden="true"
            class="text-lg transition-transform duration-300 group-hover:translate-x-1"
        >
            →
        </span>

    </div>

</a>
