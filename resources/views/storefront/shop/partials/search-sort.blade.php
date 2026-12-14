<form
    action="{{ route('storefront.shop') }}"
    method="GET"
    class="mb-10 flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
>

    <div class="flex flex-1 gap-3">

        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search products..."
            class="w-full max-w-sm border-[#DDDCD3] bg-white text-sm focus:border-[#354A3D] focus:ring-[#354A3D]"
        >

        <button
            type="submit"
            class="bg-[#354A3D] px-6 text-xs font-semibold tracking-wider text-white hover:bg-[#526B55]"
        >
            SEARCH
        </button>

    </div>

    <select
        name="sort"
        onchange="this.form.submit()"
        class="border-[#DDDCD3] bg-white text-sm focus:border-[#354A3D] focus:ring-[#354A3D]"
    >

        <option value="latest" @selected(request('sort', 'latest') === 'latest')>
            Latest Products
        </option>

        <option value="price_low" @selected(request('sort') === 'price_low')>
            Price: Low to High
        </option>

        <option value="price_high" @selected(request('sort') === 'price_high')>
            Price: High to Low
        </option>

        <option value="name" @selected(request('sort') === 'name')>
            Name: A to Z
        </option>

    </select>

    @foreach(request()->except('search', 'sort', 'page') as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach

</form>
