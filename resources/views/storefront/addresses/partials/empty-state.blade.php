
<div class="bg-white px-6 py-16 text-center">

    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E9EEE8]">
        <svg
            class="h-7 w-7 text-[#354A3D]"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                d="M12 21s8-7.5 8-13a8 8 0 0 0-16 0c0 5.5 8 13 8 13Z"
                stroke-width="1.5"
            />
            <circle cx="12" cy="8" r="2.5" stroke-width="1.5"/>
        </svg>
    </div>

    <h3 class="mt-5 font-serif text-2xl text-[#292D28]">
        No Saved Addresses
    </h3>

    <p class="mt-2 text-sm text-gray-500">
        You haven't added any delivery addresses yet.
    </p>

    <button
        type="button"
        @click="showForm = true"
        class="mt-6 bg-[#354A3D] px-6 py-3 text-xs uppercase tracking-widest text-white hover:bg-[#26372D]"
    >
        Add Your First Address
    </button>

</div>
