
<div class="border border-[#EAE8E1] bg-white p-6 sm:p-8">

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
            Step 01
        </p>

        <h2 class="mt-2 font-serif text-2xl text-[#30382F]">
            Contact Information
        </h2>

        <p class="mt-2 text-xs text-gray-500">
            Enter the details we need to contact you about your order.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <div>
            <label for="first_name" class="mb-2 block text-xs font-medium text-gray-600">
                First Name *
            </label>

            <input
                id="first_name"
                type="text"
                name="first_name"
                value="{{ old('first_name') }}"
                required
                autocomplete="given-name"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none transition focus:border-[#82917C] focus:ring-1 focus:ring-[#82917C]"
            >
        </div>

        <div>
            <label for="last_name" class="mb-2 block text-xs font-medium text-gray-600">
                Last Name *
            </label>

            <input
                id="last_name"
                type="text"
                name="last_name"
                value="{{ old('last_name') }}"
                required
                autocomplete="family-name"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none transition focus:border-[#82917C] focus:ring-1 focus:ring-[#82917C]"
            >
        </div>

        <div class="md:col-span-2">
            <label for="email" class="mb-2 block text-xs font-medium text-gray-600">
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', auth()->user()->email ?? '') }}"
                placeholder="your@email.com"
                autocomplete="email"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none transition focus:border-[#82917C] focus:ring-1 focus:ring-[#82917C]"
            >
        </div>

        <div class="md:col-span-2">
            <label for="phone" class="mb-2 block text-xs font-medium text-gray-600">
                Phone Number *
            </label>

            <input
                id="phone"
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="+855"
                required
                autocomplete="tel"
                class="w-full border border-[#E5E3DC] px-4 py-3 text-sm outline-none transition focus:border-[#82917C] focus:ring-1 focus:ring-[#82917C]"
            >
        </div>

    </div>

</div>
