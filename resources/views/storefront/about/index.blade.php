
@extends('layouts.storefront')

@section('title', 'About Us | Lumiere Skincare')

@section('content')

    @include('storefront.about.partials.hero')

    @include('storefront.about.partials.our-story')

    @include('storefront.about.partials.philosophy')

    @include('storefront.about.partials.mission-vision')

    @include('storefront.about.partials.core-values')

    @include('storefront.about.partials.call-to-action')

@endsection
