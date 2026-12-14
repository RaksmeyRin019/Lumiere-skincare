@extends('layouts.storefront')

@section('title', 'Shopping Bag | Lumiere Skincare')

@section('content')

    @include('storefront.cart.partials.page-header')

    <section class="mx-auto min-h-[450px] max-w-7xl px-5 py-12 sm:px-8 md:py-16">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="mb-6 border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="mb-6 border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mb-6 border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($cartItems->isEmpty())

            @include('storefront.cart.partials.empty-state')

        @else

            <div class="grid items-start gap-10 lg:grid-cols-3 lg:gap-12">

                <div class="lg:col-span-2">
                    @include('storefront.cart.partials.cart-items')
                </div>

                <div>
                    @include('storefront.cart.partials.order-summary')
                </div>

            </div>

        @endif

    </section>

@endsection