
@extends('layouts.storefront')

@section('title', 'Checkout | Lumiere Skincare')

@section('content')

    @include('storefront.checkout.partials.page-header')

    <section class="bg-[#F8F7F3] py-12 md:py-16">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-medium">Please check the following:</p>

                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('storefront.checkout.store') }}"
                x-data="{
                    subtotal: {{ (float) $subtotal }},

                    selectedAddressId: @js(
                        (string) old(
                            'address_choice',
                            old('saved_address_id') ?: ($defaultAddress?->id ?? 'new')
                        )
                    ),

                    selectedShippingMethodId: @js(
                        (string) old('shipping_method_id', $shippingMethods->first()?->id ?? '')
                    ),

                    shippingOptions: @js(
                        $shippingMethods->mapWithKeys(fn ($method) => [
                            (string) $method->id => (float) $method->price
                        ])->all()
                    ),

                    get shippingFee() {
                        return Number(this.shippingOptions[this.selectedShippingMethodId] ?? 0);
                    },

                    get total() {
                        return this.subtotal + this.shippingFee;
                    }
                }"
            >
                @csrf

                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-3 lg:gap-10">

                    <div class="space-y-6 lg:col-span-2">

                        @include('storefront.checkout.partials.contact-information')

                        @include('storefront.checkout.partials.shipping-address')

                        @include('storefront.checkout.partials.delivery-method')

                        @include('storefront.checkout.partials.payment-method')

                    </div>

                    <div>
                        @include('storefront.checkout.partials.order-summary')
                    </div>

                </div>

            </form>

        </div>
    </section>

@endsection
