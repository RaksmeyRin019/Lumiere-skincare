
@if($relatedProducts->isNotEmpty())

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">

        <div class="text-center">

            <p class="text-xs tracking-[0.3em] text-[#829078]">
                YOU MAY ALSO LOVE
            </p>

            <h2 class="mt-4 font-serif text-4xl text-[#354A3D]">
                Related Products
            </h2>

        </div>

        <div class="mt-12 grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-4">

            @foreach($relatedProducts as $relatedProduct)

                <x-storefront.product-card :product="$relatedProduct" />

            @endforeach

        </div>

    </section>

@endif
