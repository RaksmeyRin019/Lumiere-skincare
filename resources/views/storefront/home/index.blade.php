@extends('layouts.storefront')

@section('title', 'Lumiere Skincare | Beauty in Every Detail')

@section('content')

    @include('storefront.home.sections.hero')

    @include('storefront.home.sections.categories')

    @include('storefront.home.sections.featured-products')

    @include('storefront.home.sections.brand-story')

    @include('storefront.home.sections.newsletter')

@endsection
