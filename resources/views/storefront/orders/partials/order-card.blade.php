
<div class="mb-5 bg-white p-6 md:p-8">

    {{-- Order Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E3DC] pb-5">

        <div>
            <p class="text-xs text-gray-400">
                Order Number
            </p>

            <h3 class="mt-1 font-medium text-[#354A3D]">
                #{{ $order->order_number }}
            </h3>
        </div>

        @include('storefront.orders.partials.order-status', [
            'status' => $order->status,
        ])

    </div>

    {{-- Order Information --}}
    <div class="grid grid-cols-2 gap-5 py-6 md:grid-cols-3">

        {{-- Order Date --}}
        <div>
            <p class="text-xs text-gray-400">
                Order Date
            </p>

            <p class="mt-2 text-sm text-[#292D28]">
                {{ optional($order->placed_at ?? $order->created_at)->format('d F Y') }}
            </p>
        </div>

        {{-- Total --}}
        <div>
            <p class="text-xs text-gray-400">
                Total Amount
            </p>

            <p class="mt-2 text-sm font-semibold text-[#354A3D]">
                ${{ number_format($order->total, 2) }}
            </p>
        </div>

        {{-- Payment Method --}}
        <div>
            <p class="text-xs text-gray-400">
                Payment Method
            </p>

            <p class="mt-2 text-sm text-[#292D28]">
                @switch($order->payment_method)

                    @case('cash_on_delivery')
                        Cash on Delivery
                        @break

                    @case('bank_transfer')
                        Bank Transfer
                        @break

                    @default
                        {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Not specified')) }}

                @endswitch
            </p>
        </div>

    </div>

    {{-- Order Footer --}}
    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#E5E3DC] pt-5">

        <p class="text-xs text-gray-500">
            {{ $order->items_count }}
            {{ $order->items_count === 1 ? 'item' : 'items' }}
            in this order
        </p>

        <a href="{{ route('storefront.orders.show', $order) }}"
           class="inline-block border border-[#354A3D] px-5 py-3 text-xs uppercase tracking-widest text-[#354A3D] transition hover:bg-[#354A3D] hover:text-white">
            View Details
        </a>

    </div>

</div>
