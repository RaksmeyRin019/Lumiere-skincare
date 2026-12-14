
@php
    $hasDiscount = $product->discount_price
        && $product->discount_price < $product->price;

    $currentPrice = $hasDiscount
        ? $product->discount_price
        : $product->price;
@endphp

<div class="flex flex-col justify-center">

    {{-- Brand --}}
    <p class="text-xs uppercase tracking-[0.25em] text-[#829078]">
        {{ $product->brand?->name ?? 'Lumiere Collection' }}
    </p>

    {{-- Product Name --}}
    <h1 class="mt-5 font-serif text-4xl leading-tight text-[#354A3D] sm:text-5xl">
        {{ $product->name }}
    </h1>

    {{-- Rating --}}
    <div class="mt-5 flex flex-wrap items-center gap-3">

        @if($reviewCount > 0)

            <div class="flex items-center gap-1 text-[#B28B52]">

                @for($i = 1; $i <= 5; $i++)
                    <span>{{ $i <= round($averageRating) ? '★' : '☆' }}</span>
                @endfor

            </div>

            <span class="text-xs text-[#85877F]">
                {{ number_format($averageRating, 1) }}
                ({{ $reviewCount }} reviews)
            </span>

        @else

            <span class="text-xs text-[#85877F]">
                No reviews yet
            </span>

        @endif

    </div>

    {{-- Price --}}
    <div class="mt-7 flex items-center gap-4">

        <span class="font-serif text-3xl text-[#354A3D]">
            ${{ number_format((float) $currentPrice, 2) }}
        </span>

        @if($hasDiscount)

            <span class="text-lg text-gray-400 line-through">
                ${{ number_format((float) $product->price, 2) }}
            </span>

            <span class="bg-[#E8E9DF] px-3 py-1 text-xs text-[#354A3D]">
                SALE
            </span>

        @endif

    </div>

    <div class="my-8 border-t border-[#EAE8E1]"></div>

    {{-- Description --}}
    <div>

        <h2 class="font-serif text-xl text-[#354A3D]">
            Product Description
        </h2>

        <p class="mt-4 whitespace-pre-line text-sm leading-8 text-[#777B70]">
            {{ $product->description ?: 'Discover a skincare essential thoughtfully selected for your daily routine.' }}
        </p>

    </div>

    {{-- Stock --}}
    <div class="mt-7">

        @if($product->stock > 0)

            <p class="flex items-center gap-2 text-sm text-[#526B55]">
                <span class="h-2 w-2 rounded-full bg-[#718C6D]"></span>
                In Stock
            </p>

        @else

            <p class="text-sm text-red-600">
                Currently Out of Stock
            </p>

        @endif

    </div>

    {{-- Quantity --}}
    <div class="mt-8">

        <p class="mb-3 text-xs font-semibold tracking-wider text-[#354A3D]">
            QUANTITY
        </p>

        <div class="inline-flex items-center border border-[#DDDCD3]">

            <button
                type="button"
                @click="if (quantity > 1) quantity--"
                class="px-5 py-3 text-lg hover:bg-[#EAE9E0]"
                aria-label="Decrease quantity"
            >
                −
            </button>

            <span
                class="min-w-12 text-center text-sm"
                x-text="quantity"
            ></span>

            <button
                type="button"
                @click="if (quantity < {{ max(0, (int) $product->stock) }}) quantity++"
                :disabled="quantity >= {{ max(0, (int) $product->stock) }}"
                class="px-5 py-3 text-lg hover:bg-[#EAE9E0] disabled:cursor-not-allowed disabled:opacity-40"
                aria-label="Increase quantity"
            >
                +
            </button>

        </div>

    </div>

    {{-- Add to Cart --}}
    <form
        method="POST"
        action="{{ route('storefront.cart.store', $product) }}"
        class="mt-6"
    >

        @csrf

        <input
            type="hidden"
            name="quantity"
            :value="quantity"
        >

        <button
            type="submit"
            @disabled($product->stock <= 0)
            class="w-full bg-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D] disabled:cursor-not-allowed disabled:opacity-50"
        >
            {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
        </button>

    </form>

    {{-- Wishlist: separate form, never nested --}}
    @auth

        <form
            method="POST"
            action="{{ route('storefront.wishlist.store', $product) }}"
            class="mt-3"
        >

            @csrf

            <button
                type="submit"
                class="flex w-full items-center justify-center gap-3 border border-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-[#354A3D] transition hover:bg-[#E9EEE8]"
            >
                <span class="text-lg">♡</span>
                {{ !empty($isWishlisted) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
            </button>

        </form>

    @else

        <a
            href="{{ route('login') }}"
            class="mt-3 flex w-full items-center justify-center gap-3 border border-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-[#354A3D] transition hover:bg-[#E9EEE8]"
        >
            <span class="text-lg">♡</span>
            Login to Add to Wishlist
        </a>

    @endauth

    <p class="mt-4 text-center text-xs text-[#85877F]">
        Thoughtfully selected skincare for your daily routine.
    </p>

    <div class="my-8 border-t border-[#EAE8E1]"></div>

    {{-- Product Information --}}
    <div class="space-y-4 text-sm">

        @if($product->category)

            <p>
                <span class="text-[#85877F]">Category:</span>

                <span class="ml-2 text-[#354A3D]">
                    {{ $product->category->name }}
                </span>
            </p>

        @endif

        @if($product->brand)

            <p>
                <span class="text-[#85877F]">Brand:</span>

                <span class="ml-2 text-[#354A3D]">
                    {{ $product->brand->name }}
                </span>
            </p>

        @endif

    </div>

</div>
