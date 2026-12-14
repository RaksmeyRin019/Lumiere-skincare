
<div class="border border-[#EAE8E1] bg-white p-6 sm:p-8">

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
            Step 03
        </p>

        <h2 class="mt-2 font-serif text-2xl text-[#30382F]">
            Delivery Method
        </h2>

        <p class="mt-2 text-xs text-gray-500">
            Select your preferred delivery service.
        </p>
    </div>

    <div class="space-y-3">

        @forelse ($shippingMethods as $method)

            <label class="flex cursor-pointer items-center justify-between gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">

                <div class="flex min-w-0 items-center gap-3">

                    <input
                        type="radio"
                        name="shipping_method_id"
                        value="{{ $method->id }}"
                        x-model="selectedShippingMethodId"
                        required
                        class="accent-[#526B55]"
                    >

                    <div>
                        <p class="text-sm font-medium text-[#30382F]">
                            {{ $method->name }}
                        </p>

                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            {{ $method->description }}

                            @if ($method->estimated_days)
                                ({{ $method->estimated_days }} day(s))
                            @endif
                        </p>
                    </div>

                </div>

                <span class="shrink-0 text-sm font-semibold text-[#526B55]">
                    ${{ number_format($method->price, 2) }}
                </span>

            </label>

        @empty

            <p class="border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                No delivery methods are currently available.
            </p>

        @endforelse

    </div>

    @error('shipping_method_id')
        <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
