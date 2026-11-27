@php($benefits = [
    ['icon' => 'truck', 'title' => 'home.benefits.shippingTitle', 'desc' => 'home.benefits.shippingDesc'],
    ['icon' => 'shield-check', 'title' => 'home.benefits.secureTitle', 'desc' => 'home.benefits.secureDesc'],
    ['icon' => 'refresh', 'title' => 'home.benefits.returnTitle', 'desc' => 'home.benefits.returnDesc'],
    ['icon' => 'clock', 'title' => 'home.benefits.supportTitle', 'desc' => 'home.benefits.supportDesc'],
])
<x-layout.store :pageTitle="$pageTitle">
    <div>
        {{-- Hero --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900">
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
                <div class="relative">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                        <x-icon name="zap" :size="14" />
                        <span x-text="$t('home.heroBadge')"></span>
                    </span>
                    <h1 class="mt-5 text-title-sm font-bold leading-tight text-heading sm:text-title-md lg:text-title-lg" x-text="$t('home.heroTitle')"></h1>
                    <p class="mt-5 max-w-lg text-base text-muted" x-text="$t('home.heroSubtitle')"></p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('catalog') }}" class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white shadow-theme-md transition hover:bg-brand-600">
                            <x-icon name="cart" :size="18" />
                            <span x-text="$t('home.heroCta')"></span>
                        </a>
                        <a href="{{ route('catalog', ['sort' => 'price-asc']) }}" class="flex h-12 items-center rounded-lg border border-themed bg-white px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:bg-gray-dark dark:hover:bg-gray-800"
                            x-text="$t('home.heroSecondary')"></a>
                    </div>
                </div>
                <div class="relative hidden lg:block">
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($heroProducts as $i => $p)
                            <a href="{{ route('product', $p['slug']) }}" class="overflow-hidden rounded-2xl border border-themed shadow-theme-md {{ $i % 2 ? 'mt-8' : '' }}">
                                <img src="{{ \App\Support\ShopData::productImages($p['slug'], 1)[0] }}" alt="{{ $p['name'] }}" class="aspect-square w-full object-cover transition hover:scale-105" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Benefits --}}
        <section class="border-b border-themed bg-white dark:bg-gray-dark">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 lg:grid-cols-4 lg:px-8">
                @foreach ($benefits as $b)
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon :name="$b['icon']" :size="22" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('{{ $b['title'] }}')"></p>
                            <p class="text-xs text-muted" x-text="$t('{{ $b['desc'] }}')"></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Categories --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <x-shop.section-header titleKey="home.featuredCategories" :linkTo="route('catalog')" linkLabelKey="common.viewAll" />
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($categories as $c)
                    <x-shop.category-card :category="$c" />
                @endforeach
            </div>
        </section>

        {{-- Featured products --}}
        <section class="bg-white dark:bg-gray-dark">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <x-shop.section-header titleKey="home.featuredProducts" :linkTo="route('catalog')" linkLabelKey="common.viewAll" />
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($featured as $p)
                        <x-shop.product-card :product="$p" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Promo banner --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-600 to-brand-500 px-8 py-12 text-white sm:px-12">
                <div class="absolute -right-12 -top-12 h-56 w-56 rounded-full bg-white/10"></div>
                <div class="relative max-w-lg">
                    <p class="text-sm font-semibold uppercase tracking-wide text-white/80" x-text="$t('nav.deals')"></p>
                    <h2 class="mt-3 text-title-sm font-bold" x-text="$t('home.bestsellers')"></h2>
                    <a href="{{ route('catalog') }}" class="mt-6 inline-flex h-11 items-center rounded-lg bg-white px-6 text-sm font-medium text-brand-600 transition hover:bg-gray-100"
                        x-text="$t('home.heroCta')"></a>
                </div>
            </div>
        </section>

        {{-- Bestsellers --}}
        <section class="bg-white dark:bg-gray-dark">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <x-shop.section-header titleKey="home.bestsellers" :linkTo="route('catalog', ['sort' => 'rating'])" linkLabelKey="common.viewAll" />
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($bestsellers as $p)
                        <x-shop.product-card :product="$p" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Newsletter --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8"
            x-data="{ email: '', subscribe() { if (!this.email.trim()) return; $store.ui.notifySuccess($t('home.newsletterSuccess')); this.email = ''; } }">
            <div class="rounded-3xl border border-themed bg-gray-50 p-8 text-center dark:bg-gray-900/40 sm:p-12">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white">
                    <x-icon name="mail" :size="26" />
                </span>
                <h2 class="mt-5 text-2xl font-bold text-heading" x-text="$t('home.newsletterTitle')"></h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-muted" x-text="$t('home.newsletterSubtitle')"></p>
                <form @submit.prevent="subscribe()" class="mx-auto mt-6 flex max-w-md flex-col gap-2 sm:flex-row">
                    <input type="email" x-model="email" :placeholder="$t('home.newsletterPlaceholder')"
                        class="h-12 flex-1 rounded-lg border border-themed bg-white px-4 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    <button type="submit" class="h-12 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('home.newsletterCta')"></button>
                </form>
            </div>
        </section>
    </div>
</x-layout.store>
