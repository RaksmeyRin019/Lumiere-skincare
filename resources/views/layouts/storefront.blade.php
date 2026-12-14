<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Lumiere Skincare | Beauty in Every Detail')
    </title>

    <meta
        name="description"
        content="@yield('meta_description', 'Discover premium skincare products at Lumiere Skincare.')"
    >

    <meta name="theme-color" content="#FAF9F6">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

    @stack('styles')
</head>

<body class="bg-[#FAF9F6] font-sans text-[#292D28] antialiased">

    @include('components.storefront.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('components.storefront.footer')

    @stack('scripts')

</body>
</html>