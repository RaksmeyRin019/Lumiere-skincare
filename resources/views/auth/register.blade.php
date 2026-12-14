
@extends('layouts.storefront')

@section('title', 'Create Account | Lumiere Skincare')

@section('content')
<section class="min-h-[75vh] bg-[#F8F7F2] px-4 py-16 sm:py-24">

    <div class="mx-auto max-w-md">

        {{-- Page Header --}}
        <div class="mb-10 text-center">
            <p class="mb-3 text-xs uppercase tracking-[0.3em] text-[#718273]">
                Join Lumiere
            </p>

            <h1 class="font-serif text-4xl text-[#26372D]">
                Create Account
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Create your account and discover your skincare essentials.
            </p>
        </div>

        {{-- Registration Card --}}
        <div class="border border-[#E8E6DE] bg-white p-7 sm:p-10">

            <form
                method="POST"
                action="{{ route('register') }}"
                class="space-y-6"
            >
                @csrf

                {{-- Full Name --}}
                <div>
                    <label
                        for="name"
                        class="mb-2 block text-xs uppercase tracking-wider text-gray-600"
                    >
                        Full Name
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >

                    @error('name')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label
                        for="email"
                        class="mb-2 block text-xs uppercase tracking-wider text-gray-600"
                    >
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >

                    @error('email')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label
                        for="password"
                        class="mb-2 block text-xs uppercase tracking-wider text-gray-600"
                    >
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >

                    @error('password')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label
                        for="password_confirmation"
                        class="mb-2 block text-xs uppercase tracking-wider text-gray-600"
                    >
                        Confirm Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
                >
                    Create Account
                </button>

            </form>

            {{-- Login Link --}}
            <div class="mt-8 border-t border-[#E8E6DE] pt-6 text-center">
                <p class="text-sm text-gray-500">
                    Already have an account?

                    <a
                        href="{{ route('login') }}"
                        class="font-medium text-[#354A3D] hover:underline"
                    >
                        Sign In
                    </a>
                </p>
            </div>

        </div>

    </div>

</section>
@endsection
