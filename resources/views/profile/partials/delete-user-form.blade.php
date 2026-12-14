
<section
    class="space-y-6"
    x-data="{ showDeleteModal: @js($errors->userDeletion->isNotEmpty()) }"
>
    <header>
        <h2 class="font-serif text-2xl text-red-700">
            Delete Account
        </h2>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Permanently delete your account and all associated data.
            This action cannot be undone.
        </p>
    </header>

    <button
        type="button"
        @click="showDeleteModal = true"
        class="border border-red-200 px-6 py-3 text-xs uppercase tracking-[0.2em] text-red-700 transition hover:bg-red-50"
    >
        Delete Account
    </button>

    {{-- Confirmation Modal --}}
    <div
        x-cloak
        x-show="showDeleteModal"
        x-transition.opacity
        @keydown.escape.window="showDeleteModal = false"
        @click.self="showDeleteModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-6"
    >
        <div
            x-show="showDeleteModal"
            x-transition
            class="w-full max-w-md border border-[#E8E6DE] bg-white p-6 sm:p-8"
        >
            <h3 class="font-serif text-2xl text-[#26372D]">
                Delete Your Account?
            </h3>

            <p class="mt-3 text-sm leading-6 text-gray-500">
                This action is permanent. Please enter your password to confirm account deletion.
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-6 space-y-5">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_account_password" class="mb-2 block text-xs font-medium uppercase tracking-wider text-gray-600">
                        Confirm Your Password
                    </label>

                    <input
                        id="delete_account_password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full border border-[#E5E3DC] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-red-500"
                    >

                    @if ($errors->userDeletion->has('password'))
                        <p class="mt-2 text-xs text-red-600">
                            {{ $errors->userDeletion->first('password') }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap justify-end gap-3">
                    <button
                        type="button"
                        @click="showDeleteModal = false"
                        class="border border-[#E5E3DC] px-5 py-3 text-xs uppercase tracking-wider text-gray-600 transition hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="bg-red-700 px-5 py-3 text-xs uppercase tracking-wider text-white transition hover:bg-red-800"
                    >
                        Confirm Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
