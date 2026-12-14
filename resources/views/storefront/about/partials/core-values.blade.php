
@php
    $values = [
        [
            'number' => '01',
            'title' => 'Quality First',
            'description' => 'We value thoughtful product selection and a commitment to a positive customer experience.',
        ],
        [
            'number' => '02',
            'title' => 'Simplicity',
            'description' => 'We believe skincare routines should be easy to understand and enjoyable to maintain.',
        ],
        [
            'number' => '03',
            'title' => 'Confidence',
            'description' => 'We celebrate individual beauty and encourage everyone to feel confident in their own skin.',
        ],
        [
            'number' => '04',
            'title' => 'Care',
            'description' => 'Every customer deserves thoughtful guidance, attention, and care.',
        ],
    ];
@endphp

<section class="bg-[#F7F5F0] py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">

        <div class="mb-16 text-center">
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.3em] text-[#82917C]">
                What Matters to Us
            </p>

            <h2 class="font-serif text-4xl text-[#30382F] md:text-5xl">
                Our Core Values
            </h2>

            <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-gray-500">
                The principles that guide our approach to skincare
                and the experience we create for our customers.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($values as $value)

                <div class="bg-white p-8 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#EEF0E9]">
                        <span class="font-serif text-2xl text-[#82917C]">
                            {{ $value['number'] }}
                        </span>
                    </div>

                    <h3 class="mt-7 font-serif text-2xl text-[#30382F]">
                        {{ $value['title'] }}
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-gray-500">
                        {{ $value['description'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>
</section>
