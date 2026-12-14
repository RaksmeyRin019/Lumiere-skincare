@props(['product'])

@php
    $isWishlisted = auth()->check()
        && \App\Models\WishlistItem::where('product_id', $product->id)
            ->whereHas('wishlist', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->exists();
@endphp

<div class="group block">

    {{-- Product Image --}}
    <div class="relative aspect-[4/5] overflow-hidden bg-[#F0EEE8]">

        <a href="{{ route('storefront.product', $product) }}"
           class="block h-full w-full">

            @if($product->thumbnail)
                <img
                    src="{{ asset('storage/' . $product->thumbnail) }}"
                    alt="{{ $product->name }}"
                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                    loading="lazy"
                >
            @else
                <div class="flex h-full items-center justify-center text-sm text-[#999]">
                    Product Image
                </div>
            @endif

        </a>

        {{-- Sale Badge --}}
        @if($product->discount_price && $product->discount_price < $product->price)
            <span class="absolute left-3 top-3 bg-[#354A3D] px-3 py-1 text-[10px] tracking-wider text-white">
                SALE
            </span>
        @endif

        {{-- Wishlist Button --}}
        @auth
            <form
                method="POST"
                action="{{ route('storefront.wishlist.store', $product) }}"
                class="absolute right-3 top-3"
            >
                @csrf

                <button
                    type="submit"
                    aria-label="{{ $isWishlisted ? 'Already in wishlist' : 'Add to wishlist' }}"
                    title="{{ $isWishlisted ? 'Already in Wishlist' : 'Add to Wishlist' }}"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-xl transition hover:bg-[#354A3D] hover:text-white"
                    style="{{ $isWishlisted ? 'color: #354A3D;' : '' }}"
                >
                    {{ $isWishlisted ? '♥' : '♡' }}
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                aria-label="Login to add {{ $product->name }} to wishlist"
                title="Login to Add to Wishlist"
                class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-xl text-[#354A3D] transition hover:bg-[#354A3D] hover:text-white"
            >
                ♡
            </a>
        @endauth

    </div>

    {{-- Product Information --}}
    <a href="{{ route('storefront.product', $product) }}"
       class="block">

        <div class="pt-4">

            <p class="text-[10px] uppercase tracking-[0.18em] text-[#8A8D80]">
                {{ $product->brand?->name ?? 'Lumiere Collection' }}
            </p>

            <h3 class="mt-2 text-sm font-medium text-[#292D28]">
                {{ $product->name }}
            </h3>

            <div class="mt-2 flex items-center gap-2 text-sm">

                @if($product->discount_price && $product->discount_price < $product->price)

                    <span class="font-semibold text-[#354A3D]">
                        ${{ number_format((float) $product->discount_price, 2) }}
                    </span>

                    <span class="text-xs text-gray-400 line-through">
                        ${{ number_format((float) $product->price, 2) }}
                    </span>

                @else

                    <span class="font-semibold">
                        ${{ number_format((float) $product->price, 2) }}
                    </span>

                @endif

            </div>

        </div>

    </a>

</div>