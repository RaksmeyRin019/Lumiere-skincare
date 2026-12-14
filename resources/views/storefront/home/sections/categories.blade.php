<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">

    <div class="text-center">
        <p class="text-xs tracking-[0.3em] text-[#829078]">
            FIND YOUR ROUTINE
        </p>

        <h2 class="mt-4 font-serif text-4xl text-[#354A3D]">
            Shop by Category
        </h2>

        <p class="mt-4 text-sm text-[#85877F]">
            Everything your skin needs, thoughtfully selected.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">

        @forelse($categories as $category)

            <a
                href="{{ route('storefront.shop', ['category' => $category->id]) }}"
                class="group text-center"
            >
                <div class="aspect-square overflow-hidden rounded-full bg-[#F0EEE8]">

                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            loading="lazy"
                        >
                    @else
                        <div class="flex h-full items-center justify-center font-serif text-2xl text-[#9AA28F]">
                            {{ strtoupper(substr($category->name, 0, 1)) }}
                        </div>
                    @endif

                </div>

                <h3 class="mt-4 text-sm font-medium text-[#354A3D] transition group-hover:text-[#829078]">
                    {{ $category->name }}
                </h3>
            </a>

        @empty

            <p class="col-span-full text-center text-sm text-gray-500">
                Categories will appear here when available.
            </p>

        @endforelse

    </div>
</section>
