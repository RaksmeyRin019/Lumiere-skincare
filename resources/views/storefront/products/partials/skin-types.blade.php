
@if($product->skinTypes->isNotEmpty())

    <section class="bg-[#F0EFE9] py-16">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <p class="text-xs tracking-[0.3em] text-[#829078]">
                PERSONALIZED SKINCARE
            </p>

            <h2 class="mt-4 font-serif text-3xl text-[#354A3D]">
                Suitable Skin Types
            </h2>

            <div class="mt-8 flex flex-wrap gap-3">

                @foreach($product->skinTypes as $skinType)

                    <span class="border border-[#C9CCBF] bg-white px-6 py-3 text-sm text-[#526B55]">
                        {{ $skinType->name }}
                    </span>

                @endforeach

            </div>

        </div>

    </section>

@endif
