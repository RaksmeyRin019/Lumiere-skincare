
@extends('layouts.storefront')

@section('title', 'Sign In | Lumiere Skincare')

@section('content')
<section class="min-h-[75vh] bg-[#F8F7F2] px-4 py-16 sm:py-24">

    <div class="mx-auto max-w-md">

        {{-- Page Header --}}
        <div class="mb-10 text-center">
            <p class="mb-3 text-xs uppercase tracking-[0.3em] text-[#718273]">
                Welcome Back
            </p>

            <h1 class="font-serif text-4xl text-[#26372D]">
                Sign In
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Welcome back to Lumiere Skincare.
            </p>
        </div>

        {{-- Login Card --}}
        <div class="border border-[#E8E6DE] bg-white p-7 sm:p-10">

            {{-- Status Message --}}
            @if(session('status'))
                <div class="mb-5 border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Login Form --}}
            <form
                method="POST"
                action="{{ route('login') }}"
                class="space-y-6"
            >
                @csrf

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
                        autofocus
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
                        autocomplete="current-password"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >

                    @error('password')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me / Forgot Password --}}
                <div class="flex items-center justify-between gap-3">

                    <label class="flex items-center gap-2 text-sm text-gray-500">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="border-gray-300 text-[#354A3D] focus:ring-[#718273]"
                        >

                        Remember me
                    </label>

                    @if(Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="text-xs text-[#718273] transition hover:text-[#354A3D]"
                        >
                            Forgot password?
                        </a>
                    @endif

                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
                >
                    Sign In
                </button>

            </form>

            {{-- Register Link --}}
            <div class="mt-8 border-t border-[#E8E6DE] pt-6 text-center">
                <p class="text-sm text-gray-500">
                    Don't have an account?

                    <a
                        href="{{ route('register') }}"
                        class="font-medium text-[#354A3D] hover:underline"
                    >
                        Create Account
                    </a>
                </p>
            </div>

        </div>

    </div>

</section>
@endsection
