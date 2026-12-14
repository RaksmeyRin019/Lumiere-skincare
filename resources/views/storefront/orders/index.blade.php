
@extends('layouts.storefront')

@section('title', 'My Orders | Lumiere Skincare')

@section('content')

<section class="min-h-screen bg-[#F8F7F3] py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.25em] text-[#8A8D80]">
                Your Purchases
            </p>

            <h1 class="mt-3 font-serif text-4xl text-[#292D28] md:text-5xl">
                My Orders
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                View and manage your previous purchases.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Account Sidebar --}}
            <aside>
                @include('storefront.partials.account-sidebar')
            </aside>

            {{-- Orders Content --}}
            <div class="lg:col-span-3">

                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-serif text-2xl text-[#292D28]">
                        Order History
                    </h2>

                    <a href="{{ route('storefront.shop') }}"
                       class="text-xs uppercase tracking-widest text-[#354A3D] hover:underline">
                        Continue Shopping →
                    </a>
                </div>

                {{-- Order List --}}
                @forelse ($orders as $order)

                    @include('storefront.orders.partials.order-card', [
                        'order' => $order,
                    ])

                @empty

                    {{-- Empty State --}}
                    <div class="bg-white px-6 py-16 text-center">

                        <div class="text-4xl text-[#8A8D80]">
                            ♡
                        </div>

                        <h3 class="mt-5 font-serif text-2xl text-[#292D28]">
                            No Orders Yet
                        </h3>

                        <p class="mt-3 text-sm text-gray-500">
                            Your skincare journey starts here.
                        </p>

                        <a href="{{ route('storefront.shop') }}"
                           class="mt-7 inline-block bg-[#354A3D] px-8 py-4 text-xs uppercase tracking-widest text-white transition hover:bg-[#26372D]">
                            Explore Products
                        </a>

                    </div>

                @endforelse

                {{-- Pagination --}}
                @if ($orders->hasPages())
                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
