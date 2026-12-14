<aside class="lg:col-span-1">

    <form
        action="{{ route('storefront.shop') }}"
        method="GET"
        class="space-y-8"
    >

        <input type="hidden" name="search" value="{{ request('search') }}">
        <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">

        {{-- Categories --}}
        <div>

            <h3 class="mb-5 font-serif text-xl text-[#354A3D]">
                Categories
            </h3>

            <div class="space-y-3">

                @foreach($categories as $category)

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-[#777B70]">

                        <input
                            type="radio"
                            name="category"
                            value="{{ $category->id }}"
                            @checked((string) request('category') === (string) $category->id)
                            class="border-gray-300 text-[#354A3D] focus:ring-[#354A3D]"
                        >

                        {{ $category->name }}

                    </label>

                @endforeach

            </div>

        </div>

        <div class="border-t border-[#EAE8E1]"></div>

        {{-- Brands --}}
        <div>

            <h3 class="mb-5 font-serif text-xl text-[#354A3D]">
                Brands
            </h3>

            <div class="space-y-3">

                @foreach($brands as $brand)

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-[#777B70]">

                        <input
                            type="radio"
                            name="brand"
                            value="{{ $brand->id }}"
                            @checked((string) request('brand') === (string) $brand->id)
                            class="border-gray-300 text-[#354A3D] focus:ring-[#354A3D]"
                        >

                        {{ $brand->name }}

                    </label>

                @endforeach

            </div>

        </div>

        <button
            type="submit"
            class="w-full bg-[#354A3D] px-5 py-3 text-xs font-semibold tracking-widest text-white hover:bg-[#526B55]"
        >
            APPLY FILTERS
        </button>

        <a
            href="{{ route('storefront.shop') }}"
            class="block text-center text-xs tracking-wider text-[#777B70] underline"
        >
            CLEAR FILTERS
        </a>

    </form>

</aside>
