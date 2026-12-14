
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Address Label --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Address Name
        </label>
        <input
            type="text"
            name="label"
            value="{{ old('label', $address?->label) }}"
            placeholder="Home, Office..."
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- Recipient Name --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Recipient Name *
        </label>
        <input
            type="text"
            name="recipient_name"
            value="{{ old('recipient_name', $address?->recipient_name) }}"
            required
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- Phone --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Phone Number *
        </label>
        <input
            type="tel"
            name="phone"
            value="{{ old('phone', $address?->phone) }}"
            placeholder="+855"
            required
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- City --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            City *
        </label>
        <input
            type="text"
            name="city"
            value="{{ old('city', $address?->city) }}"
            required
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- Province --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Province
        </label>
        <input
            type="text"
            name="province"
            value="{{ old('province', $address?->province) }}"
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- Postal Code --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Postal Code
        </label>
        <input
            type="text"
            name="postal_code"
            value="{{ old('postal_code', $address?->postal_code) }}"
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

    {{-- Country --}}
    <div>
        <label class="mb-2 block text-xs text-gray-600">
            Country *
        </label>
        <input
            type="text"
            name="country"
            value="{{ old('country', $address?->country ?? 'Cambodia') }}"
            required
            class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
        >
    </div>

</div>

{{-- Address Line 1 --}}
<div>
    <label class="mb-2 block text-xs text-gray-600">
        Street Address *
    </label>
    <input
        type="text"
        name="address_line_1"
        value="{{ old('address_line_1', $address?->address_line_1) }}"
        placeholder="House number, street name..."
        required
        class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
    >
</div>

{{-- Address Line 2 --}}
<div>
    <label class="mb-2 block text-xs text-gray-600">
        Additional Address Information
    </label>
    <input
        type="text"
        name="address_line_2"
        value="{{ old('address_line_2', $address?->address_line_2) }}"
        placeholder="District, Sangkat, building..."
        class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none focus:border-[#354A3D]"
    >
</div>

{{-- Default Address --}}
<label class="flex items-center gap-3 text-sm text-gray-600">
    <input
        type="checkbox"
        name="is_default"
        value="1"
        @checked(old('is_default', $address?->is_default ?? false))
        class="h-4 w-4 accent-[#354A3D]"
    >
    Set as default address
</label>
