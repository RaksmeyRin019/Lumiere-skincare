
@extends('layouts.storefront')

@section('content')
<section class="min-h-[75vh] bg-[#F8F7F2] px-4 py-16 sm:py-24">
    <div class="mx-auto max-w-md">
        <div class="mb-10 text-center">
            <p class="mb-3 text-xs uppercase tracking-[0.3em] text-[#718273]">
                Account Recovery
            </p>

            <h1 class="font-serif text-4xl text-[#26372D]">
                Forgot Password?
            </h1>

            <p class="mt-3 text-sm leading-6 text-gray-500">
                Enter your email address and we'll send you a link to reset your password.
            </p>
        </div>

        <div class="border border-[#E8E6DE] bg-white p-7 sm:p-10">
            @if (session('status'))
                <div class="mb-5 border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-xs uppercase tracking-wider text-gray-600">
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
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
                >
                    Send Reset Link
                </button>
            </form>

            <div class="mt-8 text-center">
                <a
                    href="{{ route('login') }}"
                    class="text-sm text-[#718273] transition hover:text-[#354A3D]"
                >
                    &larr; Back to Sign In
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
