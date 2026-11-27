@php($stats = [
    ['key' => 'about.stats.customers', 'value' => '50k+'],
    ['key' => 'about.stats.products', 'value' => '12k+'],
    ['key' => 'about.stats.countries', 'value' => '18'],
    ['key' => 'about.stats.rating', 'value' => '4.8★'],
])
@php($values = [
    ['icon' => 'shield-check', 'title' => 'about.values.quality', 'desc' => 'about.values.qualityDesc'],
    ['icon' => 'users', 'title' => 'about.values.trust', 'desc' => 'about.values.trustDesc'],
    ['icon' => 'truck', 'title' => 'about.values.speed', 'desc' => 'about.values.speedDesc'],
])
<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'common.about'],
        ]" />

        <div class="mt-8 text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-title-md" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-3 max-w-xl text-base text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($stats as $s)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-2xl font-bold text-brand-600 sm:text-3xl">{{ $s['value'] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            <div class="surface-card rounded-2xl border p-7">
                <h2 class="text-xl font-bold text-heading" x-text="$t('about.storyTitle')"></h2>
                <p class="mt-3 text-sm leading-relaxed text-body" x-text="$t('about.story')"></p>
            </div>
            <div class="surface-card rounded-2xl border p-7">
                <h2 class="text-xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
                <p class="mt-3 text-sm leading-relaxed text-body" x-text="$t('about.mission')"></p>
            </div>
        </div>

        <div class="mt-12">
            <h2 class="mb-6 text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ($values as $v)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon :name="$v['icon']" :size="26" /></span>
                        <h3 class="mt-4 font-semibold text-heading" x-text="$t('{{ $v['title'] }}')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('{{ $v['desc'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.store>
