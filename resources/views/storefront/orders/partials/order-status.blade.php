
@php
    $statusStyles = [
        'pending' => 'bg-yellow-50 text-yellow-700',
        'processing' => 'bg-[#E9EEE8] text-[#354A3D]',
        'shipped' => 'bg-blue-50 text-blue-700',
        'delivered' => 'bg-green-50 text-green-700',
        'cancelled' => 'bg-red-50 text-red-700',
        'refunded' => 'bg-gray-100 text-gray-600',
    ];

    $statusStyle = $statusStyles[$status] ?? 'bg-gray-100 text-gray-600';
@endphp

<span class="{{ $statusStyle }} inline-block px-4 py-2 text-xs font-medium capitalize">
    {{ str_replace('_', ' ', $status) }}
</span>
