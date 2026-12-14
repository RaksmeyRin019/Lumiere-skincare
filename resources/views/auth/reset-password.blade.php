
@extends('layouts.storefront')

@section('content')
<section class="min-h-[75vh] bg-[#F8F7F2] px-4 py-16 sm:py-24">
    <div class="mx-auto max-w-md">
        <div class="mb-10 text-center">
            <p class="mb-3 text-xs uppercase tracking-[0.3em] text-[#718273]">
                Account Security
            </p>

            <h1 class="font-serif text-4xl text-[#26372D]">
                Reset Password
            </h1>

            <p class="mt-3 text-sm leading-6 text-gray-500">
                Create a new password for your account.
            </p>
        </div>

        <div class="border border-[#E8E6DE] bg-white p-7 sm:p-10">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $request->route('token') }}"
                >

                <div>
                    <label for="email" class="mb-2 block text-xs uppercase tracking-wider text-gray-600">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        required
                        autocomplete="username"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
                    >

                    @error('email')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-xs uppercase tracking-wider text-gray-600">
                        New Password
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
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-xs uppercase tracking-wider text-gray-600">
                        Confirm New Password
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

                <button
                    type="submit"
                    class="w-full bg-[#354A3D] px-6 py-4 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
                >
                    Reset Password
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
