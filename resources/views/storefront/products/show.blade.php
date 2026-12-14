@php
    $mainImage = $product->images->first();

    $mainImageUrl = $mainImage
        ? asset('storage/' . $mainImage->image)
        : ($product->thumbnail
            ? asset('storage/' . $product->thumbnail)
            : null);
@endphp
@extends('layouts.storefront')

@section('title', $product->name . ' | Lumiere Skincare')

@section('meta_description')
    {{ $product->description ?? 'Discover ' . $product->name . ' at Lumiere Skincare.' }}
@endsection

@section('content')

    {{-- Breadcrumb --}}
    <div class="mx-auto max-w-7xl px-6 py-6 text-xs text-[#85877F] lg:px-8">

        <a href="{{ route('storefront.home') }}" class="hover:text-[#354A3D]">
            Home
        </a>

        <span class="mx-2">/</span>

        <a href="{{ route('storefront.shop') }}" class="hover:text-[#354A3D]">
            Shop
        </a>

        <span class="mx-2">/</span>

        <span class="text-[#354A3D]">
            {{ $product->name }}
        </span>

    </div>

    {{-- Main Product Section --}}
    <section
        x-data="{
            quantity: 1,
            selectedImage: @js($mainImageUrl)
        }"
        class="mx-auto grid max-w-7xl gap-12 px-6 pb-20 lg:grid-cols-2 lg:gap-20 lg:px-8"
    >

        @include('storefront.products.partials.gallery')

        @include('storefront.products.partials.information')

    </section>

    @include('storefront.products.partials.skin-types')

    @include('storefront.products.partials.ingredients')

    @include('storefront.products.partials.reviews')

    @include('storefront.products.partials.related-products')

@endsection
