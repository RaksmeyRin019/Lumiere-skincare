@extends('layouts.storefront')

@section('title', 'Skin Concerns | Lumiere Skincare')

@section('content')

    @include('storefront.skin-concerns.partials.page-header')

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-6 md:py-24">

        @if ($skinConcerns->isEmpty())

            @include('storefront.skin-concerns.partials.empty-state')

        @else

            @include('storefront.skin-concerns.partials.concern-grid')

        @endif

    </section>

@endsection
