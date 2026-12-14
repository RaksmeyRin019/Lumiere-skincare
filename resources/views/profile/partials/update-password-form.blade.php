
<section class="space-y-6">
    <header>
        <h2 class="font-serif text-2xl text-[#26372D]">
            Update Password
        </h2>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Keep your account secure by using a strong password.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                Current Password
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
            >

            @if ($errors->updatePassword->has('current_password'))
                <p class="mt-2 text-xs text-red-600">
                    {{ $errors->updatePassword->first('current_password') }}
                </p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                New Password
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
            >

            @if ($errors->updatePassword->has('password'))
                <p class="mt-2 text-xs text-red-600">
                    {{ $errors->updatePassword->first('password') }}
                </p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                Confirm New Password
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#718273]"
            >

            @if ($errors->updatePassword->has('password_confirmation'))
                <p class="mt-2 text-xs text-red-600">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button
                type="submit"
                class="bg-[#354A3D] px-7 py-3 text-xs uppercase tracking-[0.2em] text-white transition hover:bg-[#26372D]"
            >
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm text-green-700"
                >
                    Password updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>
