<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- My Orders --}}
    <a href="{{ route('storefront.orders') }}"
       class="group bg-white p-7 transition hover:shadow-sm">

        <div class="flex h-12 w-12 items-center justify-center bg-[#E9EEE8] text-xl text-[#354A3D]">
            ♡
        </div>

        <h3 class="mt-5 font-serif text-xl text-[#292D28]">
            My Orders
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            View your order history and track purchases.
        </p>

        <span class="mt-5 inline-block text-xs uppercase tracking-widest text-[#354A3D] group-hover:underline">
            View Orders →
        </span>
    </a>

    {{-- Personal Information --}}
    <a href="{{ route('profile.edit') }}"
       class="group bg-white p-7 transition hover:shadow-sm">

        <div class="flex h-12 w-12 items-center justify-center bg-[#E9EEE8] text-xl text-[#354A3D]">
            ✧
        </div>

        <h3 class="mt-5 font-serif text-xl text-[#292D28]">
            Personal Information
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Update your name, email, and account details.
        </p>

        <span class="mt-5 inline-block text-xs uppercase tracking-widest text-[#354A3D] group-hover:underline">
            Edit Profile →
        </span>
    </a>

    {{-- Address Book --}}
    <a href="{{ route('storefront.addresses') }}"
       class="group bg-white p-7 transition hover:shadow-sm">

        <div class="flex h-12 w-12 items-center justify-center bg-[#E9EEE8] text-xl text-[#354A3D]">
            ⌖
        </div>

        <h3 class="mt-5 font-serif text-xl text-[#292D28]">
            Address Book
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Manage your delivery addresses.
        </p>

        <span class="mt-5 inline-block text-xs uppercase tracking-widest text-[#354A3D] group-hover:underline">
            Manage Addresses →
        </span>
    </a>

    {{-- Wishlist --}}
    <a href="{{ route('storefront.wishlist') }}"
       class="group bg-white p-7 transition hover:shadow-sm">

        <div class="flex h-12 w-12 items-center justify-center bg-[#E9EEE8] text-2xl text-[#354A3D]">
            ♡
        </div>

        <h3 class="mt-5 font-serif text-xl text-[#292D28]">
            My Wishlist
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            View and manage your favorite skincare products.
        </p>

        <span class="mt-5 inline-block text-xs uppercase tracking-widest text-[#354A3D] group-hover:underline">
            View Wishlist →
        </span>
    </a>

    {{-- Explore Skincare --}}
    <a href="{{ route('storefront.shop') }}"
       class="group bg-white p-7 transition hover:shadow-sm">

        <div class="flex h-12 w-12 items-center justify-center bg-[#E9EEE8] text-xl text-[#354A3D]">
            ♡
        </div>

        <h3 class="mt-5 font-serif text-xl text-[#292D28]">
            Explore Skincare
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Discover products for your skincare routine.
        </p>

        <span class="mt-5 inline-block text-xs uppercase tracking-widest text-[#354A3D] group-hover:underline">
            Shop Now →
        </span>
    </a>

</div>