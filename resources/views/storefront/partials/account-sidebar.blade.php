<div class="bg-white p-6">

    {{-- Customer Information --}}
    <div class="border-b border-[#E5E3DC] pb-6">

        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#E9EEE8] font-serif text-2xl text-[#354A3D]">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <h2 class="mt-4 font-serif text-xl text-[#292D28]">
            {{ auth()->user()->name }}
        </h2>

        <p class="mt-1 break-all text-xs text-gray-500">
            {{ auth()->user()->email }}
        </p>

    </div>

    {{-- Navigation --}}
    <nav class="mt-6 space-y-2 text-sm">

        <a href="{{ route('storefront.account') }}"
           class="block px-4 py-3 transition
           {{ request()->routeIs('storefront.account')
                ? 'bg-[#F0F1EC] font-medium text-[#354A3D]'
                : 'text-gray-500 hover:bg-[#F8F7F3] hover:text-[#354A3D]' }}">
            My Account
        </a>

        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-3 text-gray-500 transition hover:bg-[#F8F7F3] hover:text-[#354A3D]">
            Personal Information
        </a>

        <a href="{{ route('storefront.orders') }}"
           class="block px-4 py-3 transition
           {{ request()->routeIs('storefront.orders*')
                ? 'bg-[#F0F1EC] font-medium text-[#354A3D]'
                : 'text-gray-500 hover:bg-[#F8F7F3] hover:text-[#354A3D]' }}">
            My Orders
        </a>

        <a href="{{ route('storefront.addresses') }}"
           class="block px-4 py-3 transition
           {{ request()->routeIs('storefront.addresses*')
                ? 'bg-[#F0F1EC] font-medium text-[#354A3D]'
                : 'text-gray-500 hover:bg-[#F8F7F3] hover:text-[#354A3D]' }}">
            Address Book
        </a>

        <a href="{{ route('storefront.wishlist') }}"
           class="flex items-center justify-between px-4 py-3 transition
           {{ request()->routeIs('storefront.wishlist*')
                ? 'bg-[#F0F1EC] font-medium text-[#354A3D]'
                : 'text-gray-500 hover:bg-[#F8F7F3] hover:text-[#354A3D]' }}">
            <span>My Wishlist</span>
            <span class="text-lg">♡</span>
        </a>

        {{-- Sign Out --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full px-4 py-3 text-left text-red-500 transition hover:bg-red-50">
                Sign Out
            </button>
        </form>

    </nav>

</div>