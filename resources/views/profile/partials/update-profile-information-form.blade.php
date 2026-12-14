
<section class="space-y-6">
    <header>
        <h2 class="font-serif text-2xl text-[#26372D]">
            Profile Information
        </h2>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Update your account's profile information and email address.
        </p>
    </header>

    {{-- Email Verification Form --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Update Profile Form --}}
    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                Full Name
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
            >

            @error('name')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                Email Address
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
            >

            @error('email')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail)
                @if (! $user->hasVerifiedEmail())
                    <div class="mt-4 border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm text-amber-800">
                            Your email address is not verified.
                        </p>

                        <button
                            form="send-verification"
                            type="submit"
                            class="mt-2 text-sm font-medium text-[#718273] underline hover:text-[#354A3D]"
                        >
                            Resend verification email
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm text-green-700">
                                A new verification link has been sent to your email address.
                            </p>
                        @endif
                    </div>
                @else
                    <p class="mt-3 text-sm text-green-700">
                        Email address verified.
                    </p>
                @endif
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button
                type="submit"
                class="bg-[#354A3D] px-7 py-3 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
            >
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm text-green-700"
                >
                    Profile updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>
