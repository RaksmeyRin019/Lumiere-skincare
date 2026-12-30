@props([
    'href',
    'active' => false,
])

<a href="{{ $href }}"
    {{ $attributes->merge([
        'class' => $active
            ? 'inline-flex items-center px-3 py-2 text-sm font-medium text-gray-900 border-b-2 border-indigo-500'
            : 'inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700'
    ]) }}>
    {{ $slot }}
</a>
