
@extends('layouts.storefront')

@section('title', 'My Wishlist | Lumiere Skincare')

@section('content')
<section class="min-h-screen bg-[#F8F7F3] py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.25em] text-[#8A8D80]">
                Your Favorites
            </p>

            <h1 class="mt-3 font-serif text-4xl text-[#292D28] md:text-5xl">
                My Wishlist
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Your favorite skincare products, saved in one place.
            </p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-6 border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 border border-blue-200 bg-blue-50 p-4 text-sm text-blue-700">
                {{ session('info') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Reusable Account Sidebar --}}
            <aside>
                @include('storefront.partials.account-sidebar')
            </aside>

            {{-- Wishlist Content --}}
            <div class="space-y-8 lg:col-span-3">

                <div class="bg-white p-6 md:p-8">

                    {{-- Section Header --}}
                    <div class="flex items-center justify-between border-b border-[#E5E3DC] pb-5">
                        <div>
                            <h2 class="font-serif text-2xl text-[#292D28]">
                                Saved Products
                            </h2>

                            <p class="mt-2 text-sm text-gray-500">
                                Products you have added to your wishlist.
                            </p>
                        </div>

                        <span class="text-sm text-gray-500">
                            {{ $wishlist->items->count() }} items
                        </span>
                    </div>

                    @if($wishlist->items->isEmpty())

                        @include('storefront.wishlist.partials.empty-state')

                    @else

                        <div class="divide-y divide-[#E5E3DC]">

                            @foreach($wishlist->items as $item)

                                @if($item->product)
                                    @include('storefront.wishlist.partials.product-item', [
                                        'item' => $item,
                                        'product' => $item->product
                                    ])
                                @endif

                            @endforeach

                        </div>

                    @endif

                </div>

            </div>
        </div>
    </div>
</section>
@endsection
