@php($currentUser = session('user'))
<header class="surface-header sticky top-0 z-40 border-b border-themed"
    x-data="{ mobileOpen: false, catOpen: false, query: '' }">
    {{-- top utility bar --}}
    <div class="border-b border-themed bg-brand-500 text-white">
        <div class="mx-auto flex h-9 max-w-7xl items-center justify-center px-4 text-xs font-medium sm:px-6 lg:px-8">
            <x-icon name="truck" :size="14" class="mr-1.5" />
            <span x-text="$t('home.benefits.shippingDesc')"></span>
        </div>
    </div>

    <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:gap-6 lg:px-8">
        <button type="button" @click="mobileOpen = !mobileOpen"
            class="flex h-10 w-10 items-center justify-center rounded-lg text-body lg:hidden" aria-label="Menu">
            <template x-if="!mobileOpen"><x-icon name="menu" :size="22" /></template>
            <template x-if="mobileOpen"><x-icon name="x" :size="22" /></template>
        </button>

        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-lg font-bold text-white shadow-theme-md">L</span>
            <span class="hidden text-lg font-bold text-heading sm:block" x-text="$t('brand')"></span>
        </a>

        {{-- search --}}
        <form action="{{ route('search') }}" method="get" class="hidden flex-1 lg:block">
            <div class="relative mx-auto max-w-xl">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-icon name="search" :size="18" />
                </span>
                <input type="search" name="q" x-model="query" :placeholder="$t('common.searchPlaceholder')"
                    class="h-11 w-full rounded-full border border-themed bg-gray-50 pl-11 pr-4 text-sm text-body placeholder:text-muted outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
        </form>

        <div class="ml-auto flex items-center gap-1 sm:gap-2">
            <button type="button" @click="$store.ui.toggleDarkMode()" :aria-label="$t('common.theme')"
                class="flex h-10 w-10 items-center justify-center rounded-full border border-themed text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <template x-if="!$store.ui.darkMode"><x-icon name="moon" :size="18" /></template>
                <template x-if="$store.ui.darkMode"><x-icon name="sun" :size="18" /></template>
            </button>

            <x-layout.language-switcher />

            <a href="{{ route('account.wishlist') }}" :aria-label="$t('common.wishlist')"
                class="relative hidden h-10 w-10 items-center justify-center rounded-full border border-themed text-body transition hover:bg-gray-50 dark:hover:bg-gray-800 sm:flex">
                <x-icon name="heart" :size="18" />
                <span x-show="$store.wishlist.count > 0" x-cloak
                    class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-error-500 px-1 text-[10px] font-bold text-white"
                    x-text="$store.wishlist.count"></span>
            </a>

            <a href="{{ $currentUser ? route('account') : route('login') }}" :aria-label="$t('common.account')"
                class="flex h-10 w-10 items-center justify-center rounded-full border border-themed text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="user" :size="18" />
            </a>

            <button type="button" @click="$store.ui.openCartDrawer()" :aria-label="$t('common.cart')"
                class="relative flex h-10 w-10 items-center justify-center rounded-full bg-brand-500 text-white transition hover:bg-brand-600">
                <x-icon name="cart" :size="18" />
                <span x-show="$store.cart.count > 0" x-cloak
                    class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-error-500 px-1 text-[10px] font-bold text-white"
                    x-text="$store.cart.count"></span>
            </button>
        </div>
    </div>

    {{-- category nav (desktop) --}}
    <div class="border-t border-themed">
        <div class="mx-auto flex h-12 max-w-7xl items-center gap-1 px-4 sm:px-6 lg:px-8">
            <div class="relative" @click.outside="catOpen = false">
                <button type="button" @click="catOpen = !catOpen"
                    class="flex h-9 items-center gap-2 rounded-lg bg-brand-50 px-3 text-sm font-medium text-brand-700 transition hover:bg-brand-100 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="menu" :size="16" />
                    <span x-text="$t('nav.allCategories')"></span>
                    <x-icon name="chevron-down" :size="14" />
                </button>
                <div x-show="catOpen" x-transition x-cloak
                    class="surface-card absolute left-0 z-30 mt-2 w-64 rounded-xl border p-2 shadow-theme-lg">
                    @foreach ($categories as $c)
                        <a href="{{ route('category', $c['slug']) }}" @click="catOpen = false"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-body transition hover:bg-gray-50 hover:text-brand-600 dark:hover:bg-gray-800">
                            <x-icon :name="$c['icon']" :size="18" class="text-brand-500" />
                            <span x-text="$t('categories.{{ $c['slug'] }}.name')"></span>
                        </a>
                    @endforeach
                </div>
            </div>

            <nav class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('catalog') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:text-heading" x-text="$t('common.products')"></a>
                @foreach (array_slice($categories, 0, 4) as $c)
                    <a href="{{ route('category', $c['slug']) }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:text-heading"
                        x-text="$t('categories.{{ $c['slug'] }}.name')"></a>
                @endforeach
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:text-heading" x-text="$t('common.about')"></a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:text-heading" x-text="$t('common.contact')"></a>
            </nav>
        </div>
    </div>

    {{-- mobile menu --}}
    <div x-show="mobileOpen" x-transition x-cloak class="surface-card border-t border-themed lg:hidden">
        <div class="space-y-4 px-4 py-4 sm:px-6">
            <form action="{{ route('search') }}" method="get">
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-icon name="search" :size="18" />
                    </span>
                    <input type="search" name="q" :placeholder="$t('common.searchPlaceholder')"
                        class="h-11 w-full rounded-full border border-themed bg-gray-50 pl-11 pr-4 text-sm text-body outline-none dark:bg-gray-900" />
                </div>
            </form>
            <nav class="flex flex-col gap-1">
                <a href="{{ route('catalog') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.products')"></a>
                @foreach ($categories as $c)
                    <a href="{{ route('category', $c['slug']) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon :name="$c['icon']" :size="18" class="text-brand-500" />
                        <span x-text="$t('categories.{{ $c['slug'] }}.name')"></span>
                    </a>
                @endforeach
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.about')"></a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.contact')"></a>
            </nav>
        </div>
    </div>
</header>
