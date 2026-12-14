
<div
    x-show="showForm"
    x-cloak
    x-transition
    class="mb-6 bg-white p-6 md:p-8"
>
    <h3 class="font-serif text-2xl text-[#292D28]">
        Add New Address
    </h3>

    <form
        action="{{ route('storefront.addresses.store') }}"
        method="POST"
        class="mt-6 space-y-5"
    >
        @csrf

        @include('storefront.partials.address-form-fields', [
            'address' => null,
            'formId' => 'create'
        ])

        <button
            type="submit"
            class="bg-[#354A3D] px-8 py-4 text-xs uppercase tracking-widest text-white hover:bg-[#26372D]"
        >
            Save Address
        </button>
    </form>
</div>
