@extends('layouts.storefront')

@section('title', 'Collections | Lumiere Skincare')

@section('content')

    @include('storefront.collections.partials.page-header')

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-6 md:py-24">

        @if ($collections->isEmpty())

            @include('storefront.collections.partials.empty-state')

        @else

            @include('storefront.collections.partials.category-grid')

        @endif

    </section>

@endsection
