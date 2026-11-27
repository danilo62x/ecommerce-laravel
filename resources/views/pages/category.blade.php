<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'common.products', 'to' => route('catalog')],
            ['labelKey' => 'categories.' . $category['slug'] . '.name'],
        ]" />
        <div class="mb-8 mt-4">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('categories.{{ $category['slug'] }}.name')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('categories.{{ $category['slug'] }}.desc')"></p>
        </div>
        <x-shop.catalog-view :fixedCategory="$category['slug']" />
    </div>
</x-layout.store>
