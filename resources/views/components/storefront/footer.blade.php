<footer class="bg-[#303F34] text-white">

    <div class="mx-auto grid max-w-7xl gap-12 px-6 py-16 md:grid-cols-2 lg:grid-cols-4 lg:px-8">

        {{-- Brand Information --}}
        <div>
            <a href="{{ route('storefront.home') }}" class="inline-block">
                <span class="block font-serif text-3xl tracking-[0.12em]">
                    LUMIERE
                </span>

                <span class="mt-2 block text-[10px] tracking-[0.35em] text-[#C4CCBD]">
                    SKINCARE
                </span>
            </a>

            <p class="mt-6 max-w-xs text-sm leading-7 text-[#D0D5CC]">
                Thoughtful skincare for healthy, radiant skin.
                Discover the beauty of caring for yourself.
            </p>
        </div>

        {{-- Explore Links --}}
        <div>
            <h3 class="mb-5 text-xs font-semibold tracking-[0.2em]">
                EXPLORE
            </h3>

            <nav aria-label="Footer explore navigation" class="flex flex-col gap-3 text-sm text-[#D0D5CC]">
                <a href="{{ route('storefront.shop') }}" class="transition hover:text-white">
                    Shop All
                </a>

                <a href="{{ route('storefront.collections') }}" class="transition hover:text-white">
                    Collections
                </a>

                <a href="{{ route('storefront.skin-concerns') }}" class="transition hover:text-white">
                    Skin Concerns
                </a>

                <a href="{{ route('storefront.about') }}" class="transition hover:text-white">
                    About Us
                </a>
            </nav>
        </div>

        {{-- Customer Account --}}
        <div>
            <h3 class="mb-5 text-xs font-semibold tracking-[0.2em]">
                CUSTOMER CARE
            </h3>

            <nav aria-label="Footer customer navigation" class="flex flex-col gap-3 text-sm text-[#D0D5CC]">
                <a
                    href="{{ auth()->check() ? route('storefront.account') : route('login') }}"
                    class="transition hover:text-white"
                >
                    My Account
                </a>

                @auth
                    <a href="{{ route('storefront.orders') }}" class="transition hover:text-white">
                        My Orders
                    </a>

                    <a href="{{ route('storefront.addresses') }}" class="transition hover:text-white">
                        My Addresses
                    </a>

                    <a href="{{ route('storefront.wishlist') }}" class="transition hover:text-white">
                        My Wishlist
                    </a>
                @endauth
            </nav>
        </div>

        {{-- Newsletter --}}
        <div>
            <h3 class="mb-5 text-xs font-semibold tracking-[0.2em]">
                STAY CONNECTED
            </h3>

            <p class="text-sm leading-6 text-[#D0D5CC]">
                Subscribe for skincare tips and exclusive offers.
            </p>

            {{-- Newsletter integration will be added later --}}
            <form action="#" method="POST" class="mt-5 flex border-b border-[#A7B2A3]">
                @csrf

                <input
                    type="email"
                    name="email"
                    placeholder="Your email address"
                    aria-label="Your email address"
                    class="w-full border-0 bg-transparent px-0 py-3 text-sm text-white placeholder:text-[#B5BEB3] focus:ring-0"
                >

                <button
                    type="submit"
                    class="text-xs font-semibold tracking-wider transition hover:text-[#C4CCBD]"
                >
                    JOIN
                </button>
            </form>
        </div>

    </div>

    {{-- Copyright --}}
    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-3 px-6 py-6 text-xs text-[#C4CCBD] sm:flex-row lg:px-8">

            <p>
                © {{ now()->year }} Lumiere Skincare. All rights reserved.
            </p>

            <p>
                Beauty in Every Detail.
            </p>

        </div>
    </div>

</footer>