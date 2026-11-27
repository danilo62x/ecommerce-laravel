<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'catalog.title'],
        ]" />
        <h1 class="mb-8 mt-4 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('catalog.title')"></h1>
        <x-shop.catalog-view :initialSort="$initialSort" />
    </div>
</x-layout.store>
