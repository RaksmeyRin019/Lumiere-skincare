
<div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

    @foreach ($collections as $collection)

        @include('storefront.collections.partials.category-card', [
            'collection' => $collection
        ])

    @endforeach

</div>
