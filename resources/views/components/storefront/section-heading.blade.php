@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'centered' => true,
])

<div @class([
    'mb-12',
    'text-center' => $centered,
])>
    @if($eyebrow)
        <p class="mb-4 text-xs font-semibold uppercase tracking-[0.3em] text-[#82917C]">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="font-serif text-3xl text-[#30382F] md:text-5xl">
        {{ $title }}
    </h2>

    @if($description)
        <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-gray-500">
            {{ $description }}
        </p>
    @endif
</div>