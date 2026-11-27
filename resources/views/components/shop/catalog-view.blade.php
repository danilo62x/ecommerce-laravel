@props(['fixedCategory' => null, 'query' => null, 'initialSort' => 'relevance'])
{{--
  Client-side catalog: filter / sort / paginate over window.SHOP.products
  with Alpine, mirroring CatalogView.tsx (query.ts logic).
--}}
<div x-data="catalogView({
        fixedCategory: @js($fixedCategory),
        query: @js($query),
        initialSort: @js($initialSort),
    })" class="grid gap-8 lg:grid-cols-[260px_1fr]">

    {{-- Sidebar (desktop) --}}
    <aside class="hidden lg:block">
        <div class="surface-card sticky top-32 rounded-2xl border p-5">
            <x-shop.filter-sidebar :lockCategory="!is_null($fixedCategory)" />
        </div>
    </aside>

    <div>
        {{-- Toolbar --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-muted" x-text="$t('catalog.showingResults', { shown: pageItems.length, total: filtered.length })"></p>
            <div class="flex items-center gap-2">
                <button type="button" @click="mobileFilters = true"
                    class="flex h-10 items-center gap-2 rounded-lg border border-themed px-3.5 text-sm font-medium text-body lg:hidden">
                    <x-icon name="sliders" :size="16" />
                    <span x-text="$t('catalog.filters')"></span>
                </button>
                <div class="hidden items-center rounded-lg border border-themed sm:flex">
                    <button type="button" @click="view = 'grid'" :aria-label="$t('catalog.gridView')"
                        class="flex h-10 w-10 items-center justify-center rounded-l-lg"
                        :class="view === 'grid' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'text-muted'">
                        <x-icon name="grid" :size="18" />
                    </button>
                    <button type="button" @click="view = 'list'" :aria-label="$t('catalog.listView')"
                        class="flex h-10 w-10 items-center justify-center rounded-r-lg"
                        :class="view === 'list' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'text-muted'">
                        <x-icon name="list" :size="18" />
                    </button>
                </div>
                <x-shop.sort-dropdown />
            </div>
        </div>

        {{-- Empty --}}
        <template x-if="pageItems.length === 0">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="search" :size="28" />
                </span>
                <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('catalog.noResults')"></h3>
                <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('catalog.noResultsDesc')"></p>
            </div>
        </template>

        {{-- Grid --}}
        <div x-show="pageItems.length > 0 && view === 'grid'" class="grid grid-cols-2 gap-4 sm:grid-cols-3">
            <template x-for="p in pageItems" :key="p.id">
                <div x-html="cardHtml(p, 'grid')"></div>
            </template>
        </div>

        {{-- List --}}
        <div x-show="pageItems.length > 0 && view === 'list'" class="space-y-4">
            <template x-for="p in pageItems" :key="p.id">
                <div x-html="cardHtml(p, 'list')"></div>
            </template>
        </div>

        {{-- Pagination --}}
        <div x-show="totalPages > 1" class="mt-10">
            <nav class="flex items-center justify-center gap-2" aria-label="Pagination">
                <button type="button" @click="goTo(page - 1)" :disabled="page <= 1"
                    class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-themed px-3 text-sm font-medium text-muted transition hover:text-heading disabled:opacity-40" aria-label="Previous">
                    <x-icon name="chevron-left" :size="16" />
                </button>
                <template x-for="(pg, i) in pageNumbers" :key="i">
                    <span class="flex items-center">
                        <span x-show="pg === '...'" class="px-1 text-muted">…</span>
                        <button x-show="pg !== '...'" type="button" @click="goTo(pg)"
                            class="flex h-10 min-w-10 items-center justify-center rounded-lg border px-3 text-sm font-medium transition"
                            :class="pg === page ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:text-heading'"
                            x-text="pg"></button>
                    </span>
                </template>
                <button type="button" @click="goTo(page + 1)" :disabled="page >= totalPages"
                    class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-themed px-3 text-sm font-medium text-muted transition hover:text-heading disabled:opacity-40" aria-label="Next">
                    <x-icon name="chevron-right" :size="16" />
                </button>
            </nav>
        </div>
    </div>

    {{-- Mobile filter drawer --}}
    <div x-show="mobileFilters" x-cloak class="fixed inset-0 z-[60] lg:hidden">
        <div class="absolute inset-0 bg-gray-900/40" @click="mobileFilters = false"></div>
        <div class="surface-card absolute left-0 top-0 h-full w-80 max-w-[85%] overflow-y-auto border-r p-5 shadow-theme-xl">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold text-heading" x-text="$t('catalog.filters')"></h2>
                <button type="button" @click="mobileFilters = false" class="text-muted hover:text-heading">
                    <x-icon name="x" :size="20" />
                </button>
            </div>
            <x-shop.filter-sidebar :lockCategory="!is_null($fixedCategory)" />
        </div>
    </div>
</div>
