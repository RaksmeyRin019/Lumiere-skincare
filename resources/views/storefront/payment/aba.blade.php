
@extends('layouts.storefront')

@section('title', 'ABA KHQR Payment | Lumiere Skincare')

@section('content')
<section class="min-h-screen bg-[#F3F5F8] px-4 py-10 sm:px-6 lg:py-16">

    <div class="mx-auto max-w-2xl">

        {{-- Header --}}
        <div class="mb-7 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#82917C]">
                Lumiere Skincare
            </p>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#172B4D] sm:text-3xl">
                Complete Your Payment
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Secure payment powered by ABA PayWay
            </p>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-700">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Main Payment Card --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl shadow-slate-200/60">

            {{-- ABA-inspired Header --}}
            <div class="relative overflow-hidden bg-[#102B50] px-6 py-7 text-white sm:px-9">

                <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full border-[25px] border-white/5"></div>
                <div class="absolute -bottom-20 -left-10 h-40 w-40 rounded-full bg-white/5"></div>

                <div class="relative flex items-center justify-between gap-4">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-blue-200">
                            Payment Gateway
                        </p>

                        <h2 class="mt-2 text-xl font-bold">
                            ABA PAYWAY
                        </h2>

                        <p class="mt-1 text-xs text-blue-100">
                            KHQR Payment
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white text-[#102B50] shadow-lg">
                        <span class="text-2xl font-black">ABA</span>
                    </div>

                </div>

                <div class="relative mt-7 flex items-center justify-between border-t border-white/15 pt-5">
                    <div>
                        <p class="text-xs text-blue-200">Order Number</p>
                        <p class="mt-1 text-sm font-semibold tracking-wide">
                            {{ $order->order_number }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-blue-200">Payment Status</p>

                        @if ($payment->status === 'paid')
                            <span class="mt-1 inline-flex rounded-full bg-green-400/20 px-3 py-1 text-xs font-semibold text-green-200">
                                Paid
                            </span>
                        @else
                            <span class="mt-1 inline-flex rounded-full bg-amber-400/20 px-3 py-1 text-xs font-semibold text-amber-200">
                                {{ ucfirst($payment->status) }}
                            </span>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Amount --}}
            <div class="border-b border-gray-100 bg-[#FAFBFD] px-6 py-7 text-center sm:px-9">

                <p class="text-sm font-medium text-gray-500">
                    Total Amount to Pay
                </p>

                <div class="mt-2 flex items-center justify-center gap-2">
                    <span class="text-4xl font-bold tracking-tight text-[#102B50]">
                        {{ number_format((float) $payment->amount, 2) }}
                    </span>

                    <span class="mt-3 text-sm font-semibold text-gray-500">
                        {{ $payment->currency }}
                    </span>
                </div>

                <p class="mt-2 text-xs text-gray-400">
                    Please confirm the amount before completing payment.
                </p>

            </div>

            {{-- QR Payment --}}
            <div class="px-6 py-8 sm:px-9">

                <div class="text-center">

                    <h3 class="text-lg font-bold text-[#172B4D]">
                        Scan to Pay
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Open ABA Mobile or another supported banking app
                        and scan the KHQR code below.
                    </p>

                </div>

                {{-- QR Image --}}
                @if (!empty($purchase['qrImage']))
                    <div class="mx-auto mt-7 max-w-[290px] rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">

                        <img
                            src="{{ $purchase['qrImage'] }}"
                            alt="ABA KHQR Payment Code"
                            class="mx-auto h-auto w-full"
                        >

                        <div class="mt-3 border-t border-gray-100 pt-3 text-center">
                            <p class="text-xs font-semibold text-[#102B50]">
                                ABA KHQR
                            </p>

                            <p class="mt-1 text-[11px] text-gray-400">
                                Scan using your banking application
                            </p>
                        </div>

                    </div>
                @else
                    <div class="mx-auto mt-7 max-w-sm rounded-xl border border-red-200 bg-red-50 p-5 text-center">
                        <p class="text-sm font-medium text-red-700">
                            ABA QR image is unavailable.
                        </p>

                        <p class="mt-1 text-xs text-red-500">
                            Please contact support or try again.
                        </p>
                    </div>
                @endif

                {{-- Payment Instructions --}}
                <div class="mt-8 rounded-xl bg-[#F5F7FA] p-5">

                    <h4 class="text-sm font-bold text-[#172B4D]">
                        How to pay
                    </h4>

                    <div class="mt-4 space-y-4">

                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#102B50] text-xs font-bold text-white">
                                1
                            </span>

                            <p class="pt-1 text-sm leading-5 text-gray-600">
                                Open ABA Mobile or another supported banking application.
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#102B50] text-xs font-bold text-white">
                                2
                            </span>

                            <p class="pt-1 text-sm leading-5 text-gray-600">
                                Select Scan QR and scan the payment code.
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#102B50] text-xs font-bold text-white">
                                3
                            </span>

                            <p class="pt-1 text-sm leading-5 text-gray-600">
                                Verify the amount and confirm your payment.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Open ABA Mobile --}}
                @if (!empty($purchase['abapay_deeplink']))
                    <a
                        href="{{ $purchase['abapay_deeplink'] }}"
                        class="mt-6 flex w-full items-center justify-center gap-3 rounded-xl bg-[#D71920] px-6 py-4 text-sm font-bold text-white shadow-lg shadow-red-200/60 transition hover:bg-[#B9151B] active:scale-[0.99]"
                    >
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-xs font-black text-[#102B50]">
                            ABA
                        </span>

                        Open ABA Mobile
                    </a>
                @endif

                {{-- KHQR String --}}
                @if (!empty($purchase['qrString']))
                    <details class="mt-5 rounded-xl border border-gray-200">
                        <summary class="cursor-pointer px-4 py-3 text-sm font-semibold text-[#172B4D]">
                            View KHQR payment information
                        </summary>

                        <div class="border-t border-gray-100 p-4">
                            <textarea
                                readonly
                                class="w-full resize-none rounded-lg border border-gray-200 bg-gray-50 p-3 text-xs leading-5 text-gray-600 focus:outline-none"
                                rows="4"
                            >{{ $purchase['qrString'] }}</textarea>
                        </div>
                    </details>
                @endif

                {{-- Verify Payment --}}
                <div class="mt-8 border-t border-gray-100 pt-7">

                    <div class="text-center">
                        <p class="text-sm font-bold text-[#172B4D]">
                            Already completed your payment?
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Check your transaction status below.
                        </p>
                    </div>

                    @if ($payment->status !== 'paid')
                        <form
                            method="POST"
                            action="{{ route('storefront.payment.verify', $order->order_number) }}"
                            class="mt-5"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-xl border-2 border-[#102B50] bg-white px-6 py-4 text-sm font-bold text-[#102B50] transition hover:bg-[#102B50] hover:text-white"
                            >
                                I Have Completed Payment — Check Status
                            </button>
                        </form>
                    @else
                        <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-center">
                            <p class="text-sm font-bold text-green-700">
                                Payment successfully verified
                            </p>
                        </div>
                    @endif

                </div>

            </div>

            {{-- Footer --}}
            <div class="border-t border-gray-100 bg-[#FAFBFD] px-6 py-5 text-center">

                <p class="text-xs text-gray-500">
                    Secure payment for Lumiere Skincare.
                </p>

                <p class="mt-1 text-[11px] text-gray-400">
                    Powered by ABA PayWay
                </p>

            </div>

        </div>

        <p class="mt-6 text-center text-xs text-gray-400">
            Please do not close this page until your payment has been completed.
        </p>

    </div>

</section>
@endsection
