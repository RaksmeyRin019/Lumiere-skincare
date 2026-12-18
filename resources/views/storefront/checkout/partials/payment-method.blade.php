<div class="border border-[#EAE8E1] bg-white p-6 sm:p-8">

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82917C]">
            Step 04
        </p>

        <h2 class="mt-2 font-serif text-2xl text-[#30382F]">
            Payment Method
        </h2>

        <p class="mt-2 text-xs text-gray-500">
            Choose how you would like to pay for your order.
        </p>
    </div>

    <div class="space-y-3">

        {{-- Cash on Delivery --}}
        <label class="flex cursor-pointer items-center gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">
            <input
                type="radio"
                name="payment_method"
                value="cash_on_delivery"
                @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')
                required
                class="accent-[#526B55]"
            >

            <div>
                <p class="text-sm font-medium text-[#30382F]">
                    Cash on Delivery
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Pay when your order arrives.
                </p>
            </div>
        </label>

        {{-- Bank Transfer --}}
        <label class="flex cursor-pointer items-center gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">
            <input
                type="radio"
                name="payment_method"
                value="bank_transfer"
                @checked(old('payment_method') === 'bank_transfer')
                class="accent-[#526B55]"
            >

            <div>
                <p class="text-sm font-medium text-[#30382F]">
                    Bank Transfer
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Complete payment through a bank transfer.
                </p>
            </div>
        </label>

        {{-- ABA KHQR --}}
        <label class="flex cursor-pointer items-center gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">
            <input
                type="radio"
                name="payment_method"
                value="aba_payway_khqr"
                @checked(old('payment_method') === 'aba_payway_khqr')
                class="accent-[#526B55]"
            >

            <div class="flex-1">
                <p class="text-sm font-medium text-[#30382F]">
                    ABA Pay / KHQR
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Scan and pay using a supported banking app.
                </p>
            </div>

            <span class="text-xs font-semibold text-[#526B55]">
                KHQR
            </span>
        </label>

        {{-- ABA Credit / Debit Card --}}
        <label class="flex cursor-pointer items-center gap-4 border border-[#E5E3DC] p-4 transition has-[:checked]:border-[#82917C] has-[:checked]:bg-[#F7F8F4]">
            <input
                type="radio"
                name="payment_method"
                value="aba_payway_card"
                @checked(old('payment_method') === 'aba_payway_card')
                class="accent-[#526B55]"
            >

            <div class="flex-1">
                <p class="text-sm font-medium text-[#30382F]">
                    ABA Credit / Debit Card
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Pay securely using an eligible Visa or Mastercard.
                </p>
            </div>

            <span class="text-xs font-semibold text-[#526B55]">
                CARD
            </span>
        </label>

    </div>

    @error('payment_method')
        <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>