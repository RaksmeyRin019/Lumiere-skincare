{{-- Announcement Bar --}}
<div class="bg-[#354A3D] px-4 py-2 text-center text-xs tracking-[0.15em] text-white">
    COMPLIMENTARY SHIPPING ON ORDERS OVER $50
</div>

<header
    x-data="{
        mobileMenuOpen: false,
        searchOpen: false
    }"
    class="sticky top-0 z-50 border-b border-[#EAE8E1] bg-[#FAF9F6]/95 backdrop-blur-md"
>
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 lg:px-8">

        {{-- Mobile Menu Button --}}
        <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="text-2xl lg:hidden"
            :aria-expanded="mobileMenuOpen"
            aria-label="Toggle navigation"
        >
            <span x-show="!mobileMenuOpen">☰</span>
            <span x-show="mobileMenuOpen" x-cloak>✕</span>
        </button>

        {{-- Brand Logo --}}
        <a
            href="{{ route('storefront.home') }}"
            class="text-center"
            aria-label="Lumiere Skincare home"
        >
            <span class="block font-serif text-3xl tracking-[0.12em] text-[#354A3D]">
                LUMIERE
            </span>

            <span class="block text-[9px] tracking-[0.38em] text-[#898B7E]">
                SKINCARE
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav
            aria-label="Main navigation"
            class="hidden items-center gap-8 text-sm lg:flex"
        >
            <a href="{{ route('storefront.home') }}" class="transition hover:text-[#71836B]">
                Home
            </a>

            <a href="{{ route('storefront.shop') }}" class="transition hover:text-[#71836B]">
                Shop All
            </a>

            <a href="{{ route('storefront.collections') }}" class="transition hover:text-[#71836B]">
                Collections
            </a>

            <a href="{{ route('storefront.skin-concerns') }}" class="transition hover:text-[#71836B]">
                Skin Concerns
            </a>

            <a href="{{ route('storefront.about') }}" class="transition hover:text-[#71836B]">
                About Us
            </a>
        </nav>

        {{-- Customer Actions --}}
        <div class="flex items-center gap-4">

            {{-- Search --}}
            <button
                type="button"
                @click="searchOpen = !searchOpen"
                :aria-expanded="searchOpen"
                aria-label="Toggle search"
                class="transition hover:text-[#71836B]"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.5"/>
                    <path d="m16 16 4 4" stroke-width="1.5"/>
                </svg>
            </button>

            {{-- Account --}}
            <a
                href="{{ auth()->check() ? route('storefront.account') : route('login') }}"
                aria-label="My account"
                class="hidden transition hover:text-[#71836B] sm:block"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" stroke-width="1.5"/>
                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7" stroke-width="1.5"/>
                </svg>
            </a>

            {{-- Wishlist --}}
            <a
                href="{{ route('storefront.wishlist') }}"
                aria-label="My wishlist, {{ $wishlistCount }} items"
                class="relative flex items-center justify-center transition hover:text-[#71836B]"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20.8 8.7c0 5.5-8.8 11-8.8 11s-8.8-5.5-8.8-11a4.7 4.7 0 0 1 8.8-2.2 4.7 4.7 0 0 1 8.8 2.2Z"
                        stroke-width="1.5"
                    />
                </svg>

                @if($wishlistCount > 0)
                    <span class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#354A3D] px-1 text-[9px] font-medium text-white">
                        {{ $wishlistCount }}
                    </span>
                @endif
            </a>

            {{-- Shopping Cart --}}
            <a
                href="{{ route('storefront.cart') }}"
                aria-label="Shopping bag, {{ $cartCount }} items"
                class="relative flex items-center justify-center transition hover:text-[#71836B]"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M5 8h14l1 13H4L5 8Z" stroke-width="1.5"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3" stroke-width="1.5"/>
                </svg>

                @if($cartCount > 0)
                    <span class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#354A3D] px-1 text-[9px] font-medium text-white">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

        </div>
    </div>

    {{-- Search Panel --}}
    <div
        x-show="searchOpen"
        x-cloak
        x-transition
        class="border-t border-[#EAE8E1] px-5 py-4"
    >
        <form action="#" method="GET" class="mx-auto flex max-w-2xl">
            <input
                type="search"
                name="search"
                placeholder="Search skincare products..."
                aria-label="Search skincare products"
                class="w-full border-0 bg-transparent text-sm focus:ring-0"
            >

            <button
                type="submit"
                class="text-sm font-semibold text-[#354A3D]"
            >
                SEARCH
            </button>
        </form>
    </div>

    {{-- Mobile Navigation --}}
    <nav
        x-show="mobileMenuOpen"
        x-cloak
        x-transition
        aria-label="Mobile navigation"
        class="border-t border-[#EAE8E1] bg-[#FAF9F6] px-6 py-6 lg:hidden"
    >
        <div class="flex flex-col gap-5 text-sm">

            <a href="{{ route('storefront.home') }}" @click="mobileMenuOpen = false">
                Home
            </a>

            <a href="{{ route('storefront.shop') }}" @click="mobileMenuOpen = false">
                Shop All
            </a>

            <a href="{{ route('storefront.collections') }}" @click="mobileMenuOpen = false">
                Collections
            </a>

            <a href="{{ route('storefront.skin-concerns') }}" @click="mobileMenuOpen = false">
                Skin Concerns
            </a>

            <a href="{{ route('storefront.about') }}" @click="mobileMenuOpen = false">
                About Us
            </a>

            <a
                href="{{ auth()->check() ? route('storefront.account') : route('login') }}"
                @click="mobileMenuOpen = false"
            >
                My Account
            </a>

        </div>
    </nav>
</header>