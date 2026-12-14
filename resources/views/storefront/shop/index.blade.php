@extends('layouts.storefront')

@section('title', 'Shop Skincare | Lumiere Skincare')

@section('content')

    @include('storefront.shop.partials.page-header')

    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">

        @include('storefront.shop.partials.search-sort')

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-4">

            @include('storefront.shop.partials.filters')

            @include('storefront.shop.partials.product-grid')

        </div>

    </section>

@endsection
