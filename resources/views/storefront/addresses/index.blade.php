
@extends('layouts.storefront')

@section('title', 'Address Book | Lumiere Skincare')

@section('content')
<section
    class="min-h-screen bg-[#F8F7F3] py-12 md:py-16"
    x-data="{
        showForm: {{ $errors->any() ? 'true' : 'false' }},
        editingAddress: null
    }"
>
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.25em] text-[#8A8D80]">
                Your Account
            </p>

            <h1 class="mt-3 font-serif text-4xl text-[#292D28] md:text-5xl">
                Address Book
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Manage your saved delivery addresses.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Reusable Account Sidebar --}}
            <aside>
                @include('storefront.partials.account-sidebar')
            </aside>

            <div class="lg:col-span-3">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="mb-6 border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="mb-6 border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-600">
                        <p class="font-medium">
                            Please check the following information:
                        </p>

                        <ul class="mt-2 list-inside list-disc">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Section Header --}}
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-2xl text-[#292D28]">
                            Saved Addresses
                        </h2>

                        <p class="mt-2 text-sm text-gray-500">
                            Your delivery destinations.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="showForm = !showForm; editingAddress = null"
                        class="bg-[#354A3D] px-6 py-3 text-xs uppercase tracking-widest text-white transition hover:bg-[#26372D]"
                    >
                        <span x-text="showForm ? 'Close Form' : '+ Add New Address'"></span>
                    </button>
                </div>

                {{-- Create Address Form --}}
                @include('storefront.addresses.partials.address-form')

                {{-- Address List --}}
                @forelse($addresses as $address)
                    @include('storefront.addresses.partials.address-card', [
                        'address' => $address
                    ])
                @empty
                    @include('storefront.addresses.partials.empty-state')
                @endforelse

                <a
                    href="{{ route('storefront.account') }}"
                    class="mt-8 inline-block text-xs uppercase tracking-widest text-[#354A3D] hover:underline"
                >
                    ← Back to My Account
                </a>

            </div>
        </div>
    </div>
</section>
@endsection
