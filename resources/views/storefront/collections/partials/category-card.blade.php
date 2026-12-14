
<a
    href="{{ route('storefront.shop', ['category' => $collection->id]) }}"
    class="group block"
>

    <div class="aspect-[4/5] overflow-hidden bg-[#F3F0E9]">

        @if ($collection->image)

            <img
                src="{{ asset('storage/' . $collection->image) }}"
                alt="{{ $collection->name }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            >

        @else

            <div class="flex h-full items-center justify-center text-sm text-gray-400">
                Collection Image
            </div>

        @endif

    </div>

    <div class="flex items-start justify-between gap-4 pt-5">

        <div class="min-w-0">

            <h2 class="font-serif text-2xl text-[#30382F] transition-colors group-hover:text-[#82917C]">
                {{ $collection->name }}
            </h2>

            @if ($collection->description)

                <p class="mt-2 line-clamp-2 text-sm leading-6 text-gray-500">
                    {{ $collection->description }}
                </p>

            @endif

            <p class="mt-3 text-xs font-medium uppercase tracking-wider text-[#82917C]">
                {{ $collection->products_count }}
                {{ $collection->products_count === 1 ? 'Product' : 'Products' }}
            </p>

        </div>

        <span
            aria-hidden="true"
            class="mt-1 shrink-0 text-xl transition-transform duration-300 group-hover:translate-x-1"
        >
            →
        </span>

    </div>

</a>
