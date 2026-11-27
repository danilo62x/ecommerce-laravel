@props(['category'])
<a href="{{ route('category', $category['slug']) }}"
    class="surface-card group flex flex-col items-center gap-3 rounded-2xl border p-6 text-center transition hover:-translate-y-1 hover:shadow-theme-md">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 transition group-hover:bg-brand-500 group-hover:text-white dark:bg-brand-500/15">
        <x-icon :name="$category['icon']" :size="26" />
    </span>
    <div>
        <h3 class="font-semibold text-heading" x-text="$t('categories.{{ $category['slug'] }}.name')"></h3>
        <p class="mt-0.5 text-xs text-muted" x-text="$t('categories.{{ $category['slug'] }}.desc')"></p>
    </div>
</a>
