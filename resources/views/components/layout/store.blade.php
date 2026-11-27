@php($shopProducts = \App\Support\ShopData::products())
@php($shopBrands = \App\Support\ShopData::brands())
@php($shopPriceBounds = \App\Support\ShopData::priceBounds())
<!DOCTYPE html>
<html lang="pt-BR" :class="{ 'dark': $store.ui.darkMode }" x-data>
<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.webmanifest" />
    <meta name="theme-color" content="#465fff" />
    <title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Loja — E-commerce Template</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // Canonical catalog data shared with Alpine stores (mirrors src/data).
        window.SHOP = {
            products: @json($shopProducts),
            categories: @json($categories),
            brands: @json($shopBrands),
            priceBounds: @json($shopPriceBounds),
        };
    </script>
    @stack('head')
</head>
<body>
    <div class="flex min-h-screen flex-col" x-data>
        <x-layout.navbar />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-layout.footer />
        <x-shop.cart-drawer />
        <x-shop.toast-stack />
    </div>
    @stack('scripts')
</body>
</html>
