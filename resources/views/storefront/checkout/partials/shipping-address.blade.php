
<div class="border border-[#EAE8E1] bg-white p-6 sm:p-8">

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
            Step 02
        </p>

        <h2 class="mt-2 font-serif text-2xl text-[#30382F]">
            Shipping Address
        </h2>

        <p class="mt-2 text-xs text-gray-500">
            Choose where you would like your order delivered.
        </p>
    </div>

    @auth
        @if ($addresses->isNotEmpty())

            <p class="text-sm text-gray-500">
                Choose a saved delivery address.
            </p>

            <div class="mt-5 space-y-3">

                @foreach ($addresses as $address)
                    <label class="flex cursor-pointer gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">

                        <input
                            type="radio"
                            name="address_choice"
                            value="{{ $address->id }}"
                            x-model="selectedAddressId"
                            class="mt-1 accent-[#526B55]"
                        >

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-medium text-[#30382F]">
                                    {{ $address->label ?: 'Delivery Address' }}
                                </span>

                                @if ($address->is_default)
                                    <span class="bg-[#E9EEE8] px-2 py-1 text-[9px] uppercase tracking-wider text-[#526B55]">
                                        Default
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-sm font-medium text-[#30382F]">
                                {{ $address->recipient_name }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $address->phone }}
                            </p>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                {{ $address->address_line_1 }}

                                @if ($address->address_line_2)
                                    <br>{{ $address->address_line_2 }}
                                @endif

                                <br>
                                {{ $address->city }}

                                @if ($address->province)
                                    , {{ $address->province }}
                                @endif

                                @if ($address->postal_code)
                                    {{ $address->postal_code }}
                                @endif

                                <br>
                                {{ $address->country }}
                            </p>

                        </div>
                    </label>
                @endforeach

            </div>
        @endif

        <label class="mt-5 flex cursor-pointer items-center gap-3 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">

            <input
                type="radio"
                name="address_choice"
                value="new"
                x-model="selectedAddressId"
                class="accent-[#526B55]"
            >

            <span class="text-sm font-medium text-[#526B55]">
                + Enter a New Delivery Address
            </span>

        </label>

        <input
            type="hidden"
            name="saved_address_id"
            :value="selectedAddressId === 'new' ? '' : selectedAddressId"
        >
    @endauth

    {{-- MANUAL ADDRESS FIELDS --}}
    <div
        class="mt-6 space-y-5"
        x-show="selectedAddressId === 'new'"
        x-cloak
    >

        <div>
            <label for="address_line_1" class="mb-2 block text-xs font-medium text-gray-600">
                Street Address *
            </label>

            <input
                id="address_line_1"
                type="text"
                name="address_line_1"
                value="{{ old('address_line_1') }}"
                placeholder="House number, street name"
                :required="selectedAddressId === 'new'"
                :disabled="selectedAddressId !== 'new'"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
            >
        </div>

        <div>
            <label for="address_line_2" class="mb-2 block text-xs font-medium text-gray-600">
                Apartment, suite, etc. (Optional)
            </label>

            <input
                id="address_line_2"
                type="text"
                name="address_line_2"
                value="{{ old('address_line_2') }}"
                placeholder="Apartment or unit"
                :disabled="selectedAddressId !== 'new'"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
            >
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label for="city" class="mb-2 block text-xs font-medium text-gray-600">
                    City *
                </label>

                <input
                    id="city"
                    type="text"
                    name="city"
                    value="{{ old('city') }}"
                    placeholder="Phnom Penh"
                    :required="selectedAddressId === 'new'"
                    :disabled="selectedAddressId !== 'new'"
                    class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
                >
            </div>

            <div>
                <label for="province" class="mb-2 block text-xs font-medium text-gray-600">
                    Province
                </label>

                <input
                    id="province"
                    type="text"
                    name="province"
                    value="{{ old('province') }}"
                    placeholder="Province"
                    :disabled="selectedAddressId !== 'new'"
                    class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
                >
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label for="postal_code" class="mb-2 block text-xs font-medium text-gray-600">
                    Postal Code
                </label>

                <input
                    id="postal_code"
                    type="text"
                    name="postal_code"
                    value="{{ old('postal_code') }}"
                    :disabled="selectedAddressId !== 'new'"
                    class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
                >
            </div>

            <div>
                <label for="country" class="mb-2 block text-xs font-medium text-gray-600">
                    Country *
                </label>

                <select
                    id="country"
                    name="country"
                    :required="selectedAddressId === 'new'"
                    :disabled="selectedAddressId !== 'new'"
                    class="w-full border border-[#E5E3DC] bg-white px-4 py-3 text-sm outline-none focus:border-[#82917C]"
                >
                    <option value="Cambodia"
                        @selected(old('country', 'Cambodia') === 'Cambodia')>
                        Cambodia
                    </option>
                </select>
            </div>

        </div>

    </div>

    {{-- DELIVERY NOTES --}}
    <div class="mt-7 border-t border-[#EAE8E1] pt-6">

        <label for="customer_note" class="mb-2 block text-xs font-medium text-gray-600">
            Delivery Notes (Optional)
        </label>

        <textarea
            id="customer_note"
            name="customer_note"
            rows="3"
            placeholder="Additional delivery instructions..."
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#82917C]"
        >{{ old('customer_note') }}</textarea>

    </div>

</div>
