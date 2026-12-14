<div class="lg:col-span-3">

    <div class="mb-7 flex items-center justify-between">

        <p class="text-sm text-[#85877F]">
            Showing {{ $products->firstItem() ?? 0 }}
            – {{ $products->lastItem() ?? 0 }}
            of {{ $products->total() }} products
        </p>

    </div>

    <div class="grid grid-cols-2 gap-x-5 gap-y-10 md:grid-cols-3">

        @forelse($products as $product)

            <x-storefront.product-card :product="$product" />

        @empty

            <div class="col-span-full py-20 text-center">

                <h3 class="font-serif text-2xl text-[#354A3D]">
                    No products found
                </h3>

                <p class="mt-3 text-sm text-[#85877F]">
                    Try changing your search or filters.
                </p>

                <a
                    href="{{ route('storefront.shop') }}"
                    class="mt-6 inline-block bg-[#354A3D] px-6 py-3 text-xs text-white"
                >
                    VIEW ALL PRODUCTS
                </a>

            </div>

        @endforelse

    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>

</div>
