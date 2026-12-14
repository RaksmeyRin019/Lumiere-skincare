@php
    $product = $item->product;

    $lineTotal = (float) $item->unit_price * $item->quantity;

    $image = $product->thumbnail
        ? asset('storage/' . $product->thumbnail)
        : null;
@endphp

<article class="flex flex-col gap-5 py-7 sm:flex-row">

    {{-- PRODUCT IMAGE --}}
    <a href="{{ route('storefront.product', $product) }}"
       class="h-36 w-full shrink-0 overflow-hidden bg-[#F0EFE9] sm:h-36 sm:w-32">

        @if($image)
            <img
                src="{{ $image }}"
                alt="{{ $product->name }}"
                class="h-full w-full object-cover transition duration-500 hover:scale-105"
            >
        @else
            <div class="flex h-full items-center justify-center text-xs text-gray-400">
                No Image
            </div>
        @endif

    </a>

    {{-- PRODUCT DETAILS --}}
    <div class="flex min-w-0 flex-1 flex-col justify-between gap-5 sm:flex-row">

        <div class="min-w-0 flex-1">

            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#82917C]">
                {{ $product->brand?->name ?? 'Lumiere Collection' }}
            </p>

            <a href="{{ route('storefront.product', $product) }}"
               class="mt-2 block font-serif text-lg text-[#30382F] transition hover:text-[#82917C]">
                {{ $product->name }}
            </a>

            <p class="mt-2 text-xs text-gray-500">
                Unit price:
                ${{ number_format((float) $item->unit_price, 2) }}
            </p>

            {{-- UPDATE QUANTITY --}}
            <form
                action="{{ route('storefront.cart.update', $item) }}"
                method="POST"
                class="mt-4 flex flex-wrap items-center gap-3"
            >
                @csrf
                @method('PATCH')

                <label for="quantity-{{ $item->id }}"
                       class="text-xs text-gray-500">
                    Quantity
                </label>

                <input
                    id="quantity-{{ $item->id }}"
                    type="number"
                    name="quantity"
                    value="{{ $item->quantity }}"
                    min="1"
                    max="{{ $product->stock }}"
                    required
                    class="w-20 border border-[#DDDDD4] bg-white px-3 py-2 text-center text-sm text-[#30382F] outline-none focus:border-[#82917C] focus:ring-1 focus:ring-[#82917C]"
                >

                <button
                    type="submit"
                    class="text-xs font-semibold text-[#526B55] underline underline-offset-4 transition hover:text-[#30382F]"
                >
                    Update
                </button>

            </form>

            {{-- REMOVE ITEM --}}
            <form
                action="{{ route('storefront.cart.destroy', $item) }}"
                method="POST"
                class="mt-3"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="text-xs text-[#A36D65] transition hover:text-red-700"
                >
                    Remove item
                </button>
            </form>

        </div>

        {{-- LINE TOTAL --}}
        <div class="flex items-center justify-between sm:block sm:text-right">

            <span class="text-xs text-gray-500 sm:hidden">
                Item total
            </span>

            <p class="font-semibold text-[#30382F]">
                ${{ number_format($lineTotal, 2) }}
            </p>

        </div>

    </div>

</article>