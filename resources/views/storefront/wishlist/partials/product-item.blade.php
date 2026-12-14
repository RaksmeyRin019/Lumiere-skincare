
<div class="flex flex-col gap-5 py-6 sm:flex-row">

    {{-- Product Image --}}
    <a
        href="{{ route('storefront.product', $product) }}"
        class="h-36 w-full shrink-0 bg-[#EEECE5] sm:w-28"
    >
        @if($product->thumbnail)
            <img
                src="{{ asset('storage/' . $product->thumbnail) }}"
                alt="{{ $product->name }}"
                class="h-full w-full object-cover"
            >
        @else
            <div class="flex h-full items-center justify-center text-xs text-gray-400">
                No Image
            </div>
        @endif
    </a>

    {{-- Product Details --}}
    <div class="flex flex-1 flex-col justify-between">

        <div>
            <p class="text-xs uppercase tracking-wider text-[#8A8D80]">
                {{ $product->brand?->name ?? 'Lumiere Skincare' }}
            </p>

            <a
                href="{{ route('storefront.product', $product) }}"
                class="mt-2 inline-block font-serif text-xl text-[#292D28] hover:text-[#354A3D]"
            >
                {{ $product->name }}
            </a>

            <p class="mt-2 text-sm font-medium text-[#354A3D]">
                ${{ number_format($product->discount_price ?? $product->price, 2) }}
            </p>

            <p class="mt-2 text-xs text-gray-500">
                @if(!$product->is_active)
                    Currently unavailable
                @elseif($product->stock > 0)
                    In Stock
                @else
                    Out of Stock
                @endif
            </p>
        </div>

        {{-- Actions --}}
        <div class="mt-5 flex flex-wrap items-center gap-5">

            <a
                href="{{ route('storefront.product', $product) }}"
                class="bg-[#354A3D] px-5 py-3 text-xs uppercase tracking-wider text-white transition hover:bg-[#26372D]"
            >
                View Product
            </a>

            <form
                method="POST"
                action="{{ route('storefront.wishlist.destroy', $item) }}"
                onsubmit="return confirm('Remove this product from your wishlist?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="text-xs text-gray-500 underline hover:text-red-600"
                >
                    Remove
                </button>
            </form>

        </div>
    </div>
</div>
