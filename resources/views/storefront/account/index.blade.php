@extends('layouts.storefront')

@section('title', 'My Account | Lumiere Skincare')

@section('content')

@php
    $user = auth()->user();
@endphp

<section class="min-h-screen bg-[#F8F7F3] py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.25em] text-[#8A8D80]">
                Welcome Back
            </p>

            <h1 class="mt-3 font-serif text-4xl text-[#292D28] md:text-5xl">
                My Account
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Manage your personal information and orders.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Account Sidebar --}}
            <aside>
                @include('storefront.partials.account-sidebar')
            </aside>

            {{-- Main Content --}}
            <div class="space-y-8 lg:col-span-3">

                {{-- Account Overview --}}
                <div class="bg-white p-6 md:p-8">
                    <h2 class="font-serif text-2xl text-[#292D28]">
                        Account Overview
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-gray-500">
                        Hello, {{ $user->name }}!
                        Welcome to your Lumiere account. From here,
                        you can manage your personal details and
                        keep track of your skincare purchases.
                    </p>
                </div>

                {{-- Account Quick Links --}}
                @include('storefront.account.partials.quick-links')

            </div>
        </div>
    </div>
</section>

@endsection