@props(['active' => 'overview'])
@php($currentUser = session('user'))
@php($links = [
    ['route' => 'account', 'tab' => 'overview', 'icon' => 'grid', 'key' => 'account.overview'],
    ['route' => 'account.orders', 'tab' => 'orders', 'icon' => 'package', 'key' => 'account.orders'],
    ['route' => 'account.addresses', 'tab' => 'addresses', 'icon' => 'map-pin', 'key' => 'account.addresses'],
    ['route' => 'account.wishlist', 'tab' => 'wishlist', 'icon' => 'heart', 'key' => 'account.wishlist'],
])
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-shop.breadcrumb :items="[
        ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
        ['labelKey' => 'account.title'],
    ]" />
    <h1 class="mb-8 mt-4 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('account.title')"></h1>

    <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
        <aside>
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center gap-3 border-b border-themed pb-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-500 text-lg font-semibold text-white">{{ mb_strtoupper(mb_substr($currentUser['name'] ?? 'U', 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate font-medium text-heading">{{ $currentUser['name'] ?? '' }}</p>
                        <p class="truncate text-xs text-muted">{{ $currentUser['email'] ?? '' }}</p>
                    </div>
                </div>
                <nav class="mt-4 space-y-1">
                    @foreach ($links as $l)
                        <a href="{{ route($l['route']) }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $active === $l['tab'] ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                            <x-icon :name="$l['icon']" :size="18" />
                            <span x-text="$t('{{ $l['key'] }}')"></span>
                        </a>
                    @endforeach
                    <form method="post" action="{{ route('logout') }}" @submit="$store.auth.logout(); $store.ui.notify($t('account.logoutSuccess'), 'info')">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                            <x-icon name="logout" :size="18" />
                            <span x-text="$t('common.logout')"></span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <div>{{ $slot }}</div>
    </div>
</div>
