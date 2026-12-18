@extends('layouts.storefront')

@section('title', 'Order Confirmation | Lumiere Skincare')

@section('content')
<section class="min-h-screen bg-[#F8F7F3] px-5 py-16">
    <div class="mx-auto max-w-2xl border border-[#E5E3DC] bg-white p-8 text-center md:p-12">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F0F4ED]">
            <span class="text-3xl text-[#526B55]">✓</span>
        </div>

        <h1 class="mt-6 text-2xl font-semibold text-[#30382F]">
            Thank You for Your Order!
        </h1>

        <p class="mt-3 text-sm text-gray-500">
            Your order has been created successfully.
        </p>

        <div class="mt-8 border-y border-gray-200 py-6">
            <p class="text-xs uppercase tracking-widest text-gray-500">
                Order Number
            </p>

            <p class="mt-2 text-lg font-semibold text-[#526B55]">
                {{ $order->order_number }}
            </p>

            <p class="mt-5 text-sm text-gray-500">Total Amount</p>

            <p class="mt-1 text-2xl font-semibold text-[#30382F]">
                {{ number_format((float) $order->total, 2) }}
                {{ $order->currency }}
            </p>

            <p class="mt-4 text-sm text-gray-500">
                Payment Status:
                <span class="font-semibold text-[#526B55]">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </p>
        </div>

        {{-- ABA Bank Transfer Information --}}
        @if ($order->payment_method === 'bank_transfer')
            <div class="mt-8 border border-[#E5E3DC] bg-[#F8F7F3] p-6 text-left">

                <h2 class="text-lg font-semibold text-[#30382F]">
                    ABA Bank Transfer
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Please transfer your payment using the following bank details.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <p class="text-xs text-gray-500">Bank Name</p>
                        <p class="mt-1 font-semibold text-[#30382F]">
                            {{ config('services.bank_transfer.bank') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Account Name</p>
                        <p class="mt-1 font-semibold text-[#30382F]">
                            {{ config('services.bank_transfer.account_name') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Account Number</p>

                        <div class="mt-1 flex items-center justify-between gap-3">
                            <p class="font-semibold text-[#30382F]">
                                {{ config('services.bank_transfer.account_number') }}
                            </p>

                            <button
                                type="button"
                                onclick="navigator.clipboard.writeText(@js(config('services.bank_transfer.account_number')))"
                                class="text-sm font-semibold text-[#526B55]"
                            >
                                Copy
                            </button>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Currency</p>
                        <p class="mt-1 font-semibold text-[#30382F]">
                            {{ config('services.bank_transfer.currency') }}
                        </p>
                    </div>

                    <div class="border-t border-[#E5E3DC] pt-5">
                        <p class="text-xs text-gray-500">Amount to Transfer</p>

                        <p class="mt-1 text-2xl font-semibold text-[#526B55]">
                            {{ number_format((float) $order->total, 2) }}
                            {{ $order->currency }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 border border-[#E5E3DC] bg-white p-4">
                    <p class="text-sm font-medium text-[#30382F]">
                        Payment Instructions
                    </p>

                    <ol class="mt-3 list-inside list-decimal space-y-2 text-sm text-gray-500">
                        <li>Open your ABA Mobile application.</li>
                        <li>Transfer the exact order amount to the account above.</li>
                        <li>Keep your transaction receipt.</li>
                        <li>Submit your payment receipt for verification.</li>
                    </ol>
                </div>

                {{-- Bank Transfer Receipt Upload --}}
                <div class="mt-6 border-t border-[#E5E3DC] pt-6">

                    <h3 class="text-base font-semibold text-[#30382F]">
                        Upload Payment Receipt
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        After transferring the money, upload your ABA transaction receipt for verification.
                    </p>

                    @if (session('success'))
                        <div class="mt-4 border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mt-4 border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if ($payment = $order->payments()->where('method', 'bank_transfer')->latest()->first())

                        @if ($payment->receipt_path)
                            <div class="mt-4 border border-[#E5E3DC] bg-white p-4">
                                <p class="text-sm font-medium text-[#526B55]">
                                    <span class="mr-1">✓</span>
                                    Receipt submitted successfully
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Submitted:
                                    {{ $payment->receipt_submitted_at?->format('d M Y, h:i A') }}
                                </p>

                                <p class="mt-2 text-xs text-gray-500">
                                    Waiting for admin verification.
                                </p>
                            </div>
                        @endif

                        @if ($payment->status !== 'paid')
                            <form
                                method="POST"
                                action="{{ route('storefront.payment.receipt', $order->order_number) }}"
                                enctype="multipart/form-data"
                                class="mt-5"
                            >
                                @csrf

                                <label class="block text-sm font-medium text-[#30382F]">
                                    Select Receipt Image
                                </label>

                                <input
                                    type="file"
                                    name="receipt"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="mt-2 block w-full border border-[#E5E3DC] bg-white p-3 text-sm"
                                >

                                <p class="mt-2 text-xs text-gray-500">
                                    JPG, JPEG, PNG or WEBP. Maximum size: 5 MB.
                                </p>

                                <button
                                    type="submit"
                                    class="mt-5 w-full bg-[#526B55] px-6 py-4 text-sm font-medium text-white transition hover:bg-[#405642]"
                                >
                                    {{ $payment->receipt_path ? 'Upload New Receipt' : 'Submit Payment Receipt' }}
                                </button>
                            </form>
                        @else
                            <p class="mt-5 text-sm font-semibold text-green-700">
                                Payment successfully verified.
                            </p>
                        @endif

                    @endif

                </div>

            </div>
        @endif

        <p class="mt-6 text-sm text-gray-500">
            Thank you for shopping with Lumiere Skincare.
        </p>

        <a
            href="{{ route('storefront.home') }}"
            class="mt-8 inline-block bg-[#526B55] px-8 py-4 text-sm font-medium text-white transition hover:bg-[#405642]"
        >
            Continue Shopping
        </a>

    </div>
</section>
@endsection