
<div class="mb-12 text-center">

    <h2 class="font-serif text-3xl text-[#30382F]">
        Find What Your Skin Needs
    </h2>

    <p class="mt-3 text-sm text-gray-500">
        Explore our skincare categories.
    </p>

</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

    @foreach ($skinConcerns as $concern)

        @include('storefront.skin-concerns.partials.concern-card', [
            'concern' => $concern
        ])

    @endforeach

</div>
