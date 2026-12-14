
@php
    $mainImage = $product->images->first();

    $mainImageUrl = $mainImage
        ? asset('storage/' . $mainImage->image)
        : ($product->thumbnail
            ? asset('storage/' . $product->thumbnail)
            : null);

    $hasDiscount = $product->discount_price
        && $product->discount_price < $product->price;
@endphp

<div>

    <div class="relative aspect-[4/5] overflow-hidden bg-[#F0EEE8]">

        @if($mainImageUrl)

            <img
                :src="selectedImage"
                alt="{{ $product->name }}"
                class="h-full w-full object-cover"
            >

        @else

            <div class="flex h-full items-center justify-center text-[#999]">
                Product image coming soon
            </div>

        @endif

        @if($hasDiscount)
            <span class="absolute left-5 top-5 bg-[#354A3D] px-4 py-2 text-xs tracking-wider text-white">
                SPECIAL OFFER
            </span>
        @endif

    </div>

    @if($product->images->count() > 1)

        <div class="mt-5 grid grid-cols-5 gap-3">

            @foreach($product->images as $image)

                <button
                    type="button"
                    @click="selectedImage = @js(asset('storage/' . $image->image))"
                    class="aspect-square overflow-hidden border-2 transition"
                    :class="selectedImage === @js(asset('storage/' . $image->image))
                        ? 'border-[#354A3D]'
                        : 'border-transparent hover:border-[#B8C0B0]'"
                    aria-label="View product image"
                >

                    <img
                        src="{{ asset('storage/' . $image->image) }}"
                        alt="{{ $image->alt_text ?? $product->name }}"
                        class="h-full w-full object-cover"
                    >

                </button>

            @endforeach

        </div>

    @endif

</div>
