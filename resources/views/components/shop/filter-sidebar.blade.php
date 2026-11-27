@props(['lockCategory' => false])
{{-- Lives inside the catalogView Alpine scope --}}
<div class="space-y-7">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-heading" x-text="$t('catalog.filters')"></h2>
        <button type="button" @click="clearFilters()" class="text-sm font-medium text-brand-600 hover:text-brand-700"
            x-text="$t('catalog.clearFilters')"></button>
    </div>

    @unless ($lockCategory)
        <div>
            <h3 class="mb-3 text-sm font-semibold text-heading" x-text="$t('catalog.category')"></h3>
            <div class="space-y-1">
                <button type="button" @click="setCategory('')"
                    class="block w-full rounded-lg px-3 py-1.5 text-left text-sm transition"
                    :class="filters.category === '' ? 'bg-brand-50 font-medium text-brand-600 dark:bg-brand-500/15' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('catalog.allCategories')"></button>
                <template x-for="c in allCategories" :key="c.slug">
                    <button type="button" @click="setCategory(c.slug)"
                        class="block w-full rounded-lg px-3 py-1.5 text-left text-sm transition"
                        :class="filters.category === c.slug ? 'bg-brand-50 font-medium text-brand-600 dark:bg-brand-500/15' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                        x-text="$t('categories.' + c.slug + '.name')"></button>
                </template>
            </div>
        </div>
    @endunless

    <div>
        <h3 class="mb-3 text-sm font-semibold text-heading" x-text="$t('catalog.price')"></h3>
        <input type="range" :min="bounds.min" :max="bounds.max" step="10"
            :value="filters.maxPrice" @input="setMaxPrice($event.target.value)" class="w-full" />
        <div class="mt-2 flex justify-between text-sm text-muted">
            <span x-text="fmtPriceShort(bounds.min)"></span>
            <span class="font-medium text-heading" x-text="fmtPriceShort(filters.maxPrice)"></span>
        </div>
    </div>

    <div>
        <h3 class="mb-3 text-sm font-semibold text-heading" x-text="$t('catalog.brand')"></h3>
        <div class="max-h-56 space-y-2 overflow-y-auto pr-1">
            <template x-for="b in allBrands" :key="b">
                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-body">
                    <input type="checkbox" :checked="filters.brands.includes(b)" @change="toggleBrand(b)"
                        class="h-4 w-4 rounded border-themed accent-brand-500" />
                    <span x-text="b"></span>
                </label>
            </template>
        </div>
    </div>

    <div>
        <h3 class="mb-3 text-sm font-semibold text-heading" x-text="$t('catalog.rating')"></h3>
        <div class="space-y-1">
            @foreach ([4, 3, 2] as $r)
                <button type="button" @click="setMinRating({{ $r }})"
                    class="flex w-full items-center gap-2 rounded-lg px-3 py-1.5 text-left text-sm transition"
                    :class="filters.minRating === {{ $r }} ? 'bg-brand-50 dark:bg-brand-500/15' : 'hover:bg-gray-50 dark:hover:bg-gray-800'">
                    <x-shop.rating-stars :rating="$r" :size="14" />
                    <span class="text-muted" x-text="$t('catalog.ratingUp', { count: {{ $r }} })"></span>
                </button>
            @endforeach
        </div>
    </div>
</div>
