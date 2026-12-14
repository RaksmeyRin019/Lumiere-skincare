<div class="mx-auto max-w-lg py-12 text-center sm:py-20">

    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#EEF0E9]">
        <svg class="h-9 w-9 text-[#82917C]"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path
                stroke-width="1.4"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M5 8h14l1 13H4L5 8Z M9 9V6a3 3 0 0 1 6 0v3"
            />
        </svg>
    </div>

    <h2 class="mt-7 font-serif text-3xl text-[#30382F]">
        Your bag is waiting
    </h2>

    <p class="mx-auto mt-4 max-w-sm text-sm leading-7 text-gray-500">
        You haven't added any skincare essentials yet.
        Discover something wonderful for your routine.
    </p>

    <a href="{{ route('storefront.shop') }}"
       class="mt-8 inline-flex items-center gap-3 bg-[#30382F] px-8 py-4 text-xs font-semibold uppercase tracking-[0.15em] text-white transition hover:bg-[#526B55]">
        Explore Products
        <span aria-hidden="true">→</span>
    </a>

</div>