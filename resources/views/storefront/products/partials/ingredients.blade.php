
@if($product->ingredients->isNotEmpty())

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">

        <div class="max-w-2xl">

            <p class="text-xs tracking-[0.3em] text-[#829078]">
                WHAT'S INSIDE
            </p>

            <h2 class="mt-4 font-serif text-4xl text-[#354A3D]">
                Key Ingredients
            </h2>

            <p class="mt-4 text-sm leading-7 text-[#85877F]">
                Explore the ingredients included in this skincare formula.
            </p>

        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @foreach($product->ingredients as $ingredient)

                <div class="border border-[#EAE8E1] bg-white p-7">

                    <h3 class="font-serif text-xl text-[#354A3D]">
                        {{ $ingredient->name }}
                    </h3>

                    @if($ingredient->pivot->concentration)

                        <p class="mt-3 text-sm text-[#829078]">
                            Concentration:
                            {{ $ingredient->pivot->concentration }}
                        </p>

                    @endif

                </div>

            @endforeach

        </div>

    </section>

@endif
