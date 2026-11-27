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
    @stack('head')
</head>
<body>
    {{ $slot }}
    <x-shop.toast-stack />
    @stack('scripts')
</body>
</html>
