@php
    $hero = $banners->first();
@endphp

<section class="relative overflow-hidden bg-[#EAE9E0]">
    <div class="grid min-h-[580px] lg:grid-cols-2">

        <div class="flex items-center px-7 py-20 sm:px-12 lg:px-20">
            <div class="max-w-xl">

                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#75816D]">
                    YOUR SKINCARE JOURNEY STARTS HERE
                </p>

                <h1 class="mt-7 font-serif text-5xl leading-[1.15] text-[#354A3D] sm:text-6xl lg:text-7xl">
                    Beauty begins
                    <span class="italic">with care.</span>
                </h1>

                <p class="mt-7 max-w-md text-sm leading-8 text-[#777B70]">
                    Discover thoughtful skincare essentials designed
                    to nourish your skin and celebrate your natural beauty.
                </p>

                <a
                    href="#featured-products"
                    class="mt-9 inline-flex items-center gap-5 bg-[#354A3D] px-8 py-4 text-xs font-semibold tracking-[0.18em] text-white transition hover:bg-[#526B55]"
                >
                    EXPLORE COLLECTION
                    <span>→</span>
                </a>

                <div class="mt-12 flex items-center gap-8 text-xs text-[#777B70]">

                    <div>
                        <p class="font-serif text-2xl text-[#354A3D]">01</p>
                        <p class="mt-1">Thoughtful Care</p>
                    </div>

                    <div class="h-10 w-px bg-[#C9C9BC]"></div>

                    <div>
                        <p class="font-serif text-2xl text-[#354A3D]">02</p>
                        <p class="mt-1">Skin First</p>
                    </div>

                    <div class="h-10 w-px bg-[#C9C9BC]"></div>

                    <div>
                        <p class="font-serif text-2xl text-[#354A3D]">03</p>
                        <p class="mt-1">Natural Beauty</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="relative min-h-[380px] lg:min-h-full">

            @if($hero?->image)
                <img
                    src="{{ asset('storage/' . $hero->image) }}"
                    alt="{{ $hero->title ?? 'Lumiere Skincare collection' }}"
                    class="absolute inset-0 h-full w-full object-cover"
                >
            @else
                <img
                    src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1200&q=85"
                    alt="Skincare collection"
                    class="absolute inset-0 h-full w-full object-cover"
                >
            @endif

        </div>
    </div>
</section>
