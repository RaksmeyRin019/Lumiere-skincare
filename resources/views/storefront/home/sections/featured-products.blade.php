<section id="featured-products" class="bg-[#F0EFE9] py-20">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

            <div>
                <p class="text-xs tracking-[0.3em] text-[#829078]">
                    THE LUMIERE EDIT
                </p>

                <h2 class="mt-4 font-serif text-4xl text-[#354A3D]">
                    Featured Products
                </h2>

                <p class="mt-3 text-sm text-[#85877F]">
                    Your new skincare favorites are waiting.
                </p>
            </div>

            <a
                href="{{ route('storefront.shop') }}"
                class="text-xs font-semibold tracking-[0.15em] text-[#354A3D] hover:text-[#829078]"
            >
                VIEW ALL PRODUCTS →
            </a>

        </div>

        <div class="mt-12 grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4 lg:gap-x-7">

            @forelse($products as $product)

                <x-storefront.product-card :product="$product" />

            @empty

                <div class="col-span-full py-16 text-center">
                    <p class="font-serif text-2xl text-[#354A3D]">
                        Something beautiful is coming.
                    </p>

                    <p class="mt-3 text-sm text-gray-500">
                        Products will appear here when they are available.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</section>
