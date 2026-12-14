
<div class="mb-5 border {{ $address->is_default ? 'border-[#D7DED4]' : 'border-[#E5E3DC]' }} bg-white p-6">

    {{-- Address Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <span class="text-sm font-medium text-[#292D28]">
            {{ $address->label ?: 'Delivery Address' }}
        </span>

        @if($address->is_default)
            <span class="bg-[#E9EEE8] px-3 py-1 text-[10px] uppercase tracking-wider text-[#354A3D]">
                Default
            </span>
        @endif
    </div>

    {{-- Address Information --}}
    <div class="mt-6 space-y-2 text-sm">
        <p class="font-medium text-[#292D28]">
            {{ $address->recipient_name }}
        </p>

        <p class="text-gray-500">
            {{ $address->phone }}
        </p>

        <p class="leading-6 text-gray-500">
            {{ $address->address_line_1 }}

            @if($address->address_line_2)
                <br>{{ $address->address_line_2 }}
            @endif

            <br>
            {{ $address->city }}

            @if($address->province)
                , {{ $address->province }}
            @endif

            @if($address->postal_code)
                {{ $address->postal_code }}
            @endif

            <br>
            {{ $address->country }}
        </p>
    </div>

    {{-- Actions --}}
    <div class="mt-6 flex flex-wrap gap-5 border-t border-[#E5E3DC] pt-5">

        <button
            type="button"
            @click="editingAddress = editingAddress === {{ $address->id }} ? null : {{ $address->id }}; showForm = false"
            class="text-xs text-[#354A3D] hover:underline"
        >
            Edit
        </button>

        @if(!$address->is_default)
            <form
                action="{{ route('storefront.addresses.default', $address) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="text-xs text-[#354A3D] hover:underline"
                >
                    Set as Default
                </button>
            </form>
        @endif

        <form
            action="{{ route('storefront.addresses.destroy', $address) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to delete this address?')"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="text-xs text-red-500 hover:underline"
            >
                Delete
            </button>
        </form>

    </div>

    {{-- Edit Address Form --}}
    <div
        x-show="editingAddress === {{ $address->id }}"
        x-cloak
        x-transition
        class="mt-6 border-t border-[#E5E3DC] pt-6"
    >
        <h3 class="font-serif text-xl text-[#292D28]">
            Edit Address
        </h3>

        <form
            action="{{ route('storefront.addresses.update', $address) }}"
            method="POST"
            class="mt-5 space-y-5"
        >
            @csrf
            @method('PUT')

            @include('storefront.partials.address-form-fields', [
                'address' => $address,
                'formId' => 'edit-' . $address->id
            ])

            <div class="flex flex-wrap gap-3">
                <button
                    type="submit"
                    class="bg-[#354A3D] px-6 py-3 text-xs uppercase tracking-widest text-white hover:bg-[#26372D]"
                >
                    Update Address
                </button>

                <button
                    type="button"
                    @click="editingAddress = null"
                    class="border border-[#E5E3DC] px-6 py-3 text-xs uppercase tracking-widest text-gray-600 hover:bg-gray-50"
                >
                    Cancel
                </button>
            </div>
        </form>
    </div>

</div>
