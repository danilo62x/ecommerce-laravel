<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ q: @js($query) }">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'common.search'],
        ]" />
        <h1 class="mb-8 mt-4 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('search.title', { query: q })"></h1>
        <x-shop.catalog-view :query="$query" />
    </div>
</x-layout.store>
