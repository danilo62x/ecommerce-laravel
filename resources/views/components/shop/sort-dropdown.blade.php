{{-- Lives inside the catalogView Alpine scope --}}
<div class="relative" x-data="{ open: false, options: [
        { key: 'relevance', label: 'catalog.sort.relevance' },
        { key: 'price-asc', label: 'catalog.sort.priceAsc' },
        { key: 'price-desc', label: 'catalog.sort.priceDesc' },
        { key: 'newest', label: 'catalog.sort.newest' },
        { key: 'rating', label: 'catalog.sort.rating' },
    ], get currentLabel() { return (this.options.find(o => o.key === sort) || this.options[0]).label; } }"
    @click.outside="open = false">
    <button type="button" @click="open = !open"
        class="flex h-10 items-center gap-2 rounded-lg border border-themed px-3.5 text-sm font-medium text-body transition hover:text-heading">
        <span class="text-muted"><span x-text="$t('catalog.sortBy')"></span>:</span>
        <span class="text-heading" x-text="$t(currentLabel)"></span>
        <x-icon name="chevron-down" :size="16" class="text-muted" />
    </button>
    <div x-show="open" x-transition x-cloak
        class="surface-card absolute right-0 z-20 mt-2 w-52 rounded-xl border py-1 shadow-theme-lg">
        <template x-for="o in options" :key="o.key">
            <button type="button" @click="setSort(o.key); open = false"
                class="flex w-full items-center justify-between px-4 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-800"
                :class="o.key === sort ? 'font-medium text-brand-600' : 'text-body'">
                <span x-text="$t(o.label)"></span>
                <template x-if="o.key === sort"><x-icon name="check" :size="14" /></template>
            </button>
        </template>
    </div>
</div>
