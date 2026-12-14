
<x-filament-panels::page>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Total Refunded
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-950 dark:text-white">
                ${{ number_format($this->totalRefunded, 2) }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Refund Transactions
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-950 dark:text-white">
                {{ number_format($this->refundCount) }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Refunded Orders
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-950 dark:text-white">
                {{ number_format($this->refundedOrders) }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Refunded This Month
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-950 dark:text-white">
                ${{ number_format($this->monthlyRefunded, 2) }}
            </div>
        </div>

    </div>

    {{-- Monthly Refund Chart --}}
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

        <h2 class="mb-6 text-lg font-bold text-gray-950 dark:text-white">
            Monthly Refund Statistics — {{ now()->year }}
        </h2>

        @php
            $chart = $this->monthlyChartData;
            $maxValue = max($chart['data'] ?: [0]);
            $maxValue = $maxValue > 0 ? $maxValue : 1;
        @endphp

        <div class="grid grid-cols-6 gap-3 md:grid-cols-12">

            @foreach ($chart['labels'] as $index => $month)
                @php
                    $amount = $chart['data'][$index];
                    $height = ($amount / $maxValue) * 100;
                @endphp

                <div class="flex flex-col items-center gap-2">

                    <div class="flex h-40 w-full items-end justify-center rounded-lg bg-gray-100 dark:bg-gray-800">
                        <div
                            class="w-full rounded-t-md bg-primary-600 transition-all"
                            style="height: {{ $height }}%; min-height: {{ $amount > 0 ? '4px' : '0' }}"
                            title="${{ number_format($amount, 2) }}"
                        ></div>
                    </div>

                    <span class="text-xs font-medium text-gray-500">
                        {{ $month }}
                    </span>

                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                        {{ number_format($amount, 0) }}
                    </span>

                </div>
            @endforeach

        </div>

    </div>

    {{-- Refund History --}}
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-950 dark:text-white">
                Refund History
            </h2>

            <p class="text-sm text-gray-500">
                All successfully recorded refunds.
            </p>
        </div>

        {{-- Filters --}}
        <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Search
                </label>

                <input
                    type="text"
                    wire:model.live.debounce.500ms="search"
                    placeholder="Order number, reference, customer..."
                    class="w-full rounded-lg border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Refund From
                </label>

                <input
                    type="date"
                    wire:model.live="dateFrom"
                    class="w-full rounded-lg border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Refund To
                </label>

                <input
                    type="date"
                    wire:model.live="dateTo"
                    class="w-full rounded-lg border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
            </div>

        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Payment Reference</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3">Refund Amount</th>
                        <th class="px-4 py-3">Reason</th>
                        <th class="px-4 py-3">Refund Date</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y dark:divide-gray-700">

                    @forelse ($this->refunds as $refund)

                        <tr>
                            <td class="px-4 py-3 font-medium">
                                {{ $refund->order?->order_number ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->order?->customer_name ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->payment_reference ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->method }}
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ number_format((float) $refund->amount, 2) }}
                                {{ $refund->currency }}
                            </td>

                            <td class="px-4 py-3">
                                {{ data_get($refund->gateway_response, 'admin_refund.reason', '-') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->updated_at?->format('d M Y H:i') }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-success-50 px-2 py-1 text-xs font-semibold text-success-700 dark:bg-success-400/10 dark:text-success-400">
                                    Refunded
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                No refund transactions found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-5">
            {{ $this->refunds->links() }}
        </div>

    </div>

</x-filament-panels::page>
