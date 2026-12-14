
@extends('layouts.storefront')

@section('content')
<section class="min-h-screen bg-[#F8F7F2] px-4 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl">

        {{-- Page Header --}}
        <div class="mb-10">
            <p class="mb-2 text-xs uppercase tracking-[0.3em] text-[#718273]">
                My Account
            </p>

            <h1 class="font-serif text-3xl text-[#26372D] sm:text-4xl">
                Profile Settings
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Manage your personal information and account security.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Account Sidebar --}}
            <aside class="lg:col-span-1">
                @include('storefront.partials.account-sidebar')
            </aside>

            {{-- Profile Content --}}
            <div class="space-y-8 lg:col-span-3">

                <div class="border border-[#E8E6DE] bg-white p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="border border-[#E8E6DE] bg-white p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="border border-red-100 bg-white p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
