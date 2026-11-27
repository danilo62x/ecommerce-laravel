@php($currentUser = session('user'))
<x-layout.store :pageTitle="$pageTitle">
    <x-shop.account-layout active="overview">
        <div class="space-y-6" x-data="{
            get stats() {
                return [
                    { icon: 'package', label: 'account.stats.orders', value: $store.orders.orders.length, to: '{{ route('account.orders') }}' },
                    { icon: 'heart', label: 'account.stats.wishlist', value: $store.wishlist.count, to: '{{ route('account.wishlist') }}' },
                    { icon: 'map-pin', label: 'account.stats.addresses', value: ($store.auth.user ? $store.auth.user.addresses.length : {{ count($currentUser['addresses'] ?? []) }}), to: '{{ route('account.addresses') }}' },
                ];
            },
            get recent() { return $store.orders.orders.slice(0, 3); },
            fmtDate(iso) { return new Date(iso).toLocaleDateString($lang); },
        }">
            <div class="surface-card rounded-2xl border bg-gradient-to-r from-brand-500 to-brand-600 p-6 text-white">
                <h2 class="text-xl font-bold" x-text="$t('account.hello', { name: '{{ $currentUser['name'] ?? '' }}' })"></h2>
                <p class="mt-1 text-sm text-white/80" x-text="$t('account.memberSince')"></p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <template x-for="s in stats" :key="s.label">
                    <a :href="s.to" class="surface-card flex items-center gap-4 rounded-2xl border p-5 transition hover:shadow-theme-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <template x-if="s.icon === 'package'"><x-icon name="package" :size="24" /></template>
                            <template x-if="s.icon === 'heart'"><x-icon name="heart" :size="24" /></template>
                            <template x-if="s.icon === 'map-pin'"><x-icon name="map-pin" :size="24" /></template>
                        </span>
                        <div>
                            <p class="text-2xl font-bold text-heading" x-text="s.value"></p>
                            <p class="text-sm text-muted" x-text="$t(s.label)"></p>
                        </div>
                    </a>
                </template>
            </div>

            <div class="surface-card rounded-2xl border p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-heading" x-text="$t('account.recentOrders')"></h3>
                    <a href="{{ route('account.orders') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="recent.length === 0">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="package" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('account.noOrders')"></h3>
                        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('account.noOrdersDesc')"></p>
                    </div>
                </template>
                <div x-show="recent.length > 0" class="space-y-3">
                    <template x-for="o in recent" :key="o.id">
                        <div class="flex items-center justify-between rounded-xl border border-themed p-4">
                            <div>
                                <p class="font-medium text-heading" x-text="o.id"></p>
                                <p class="text-xs text-muted" x-text="fmtDate(o.createdAt)"></p>
                            </div>
                            <span class="font-semibold text-heading" x-text="$price(o.total)"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </x-shop.account-layout>
</x-layout.store>
