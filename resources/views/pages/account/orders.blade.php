<x-layout.store :pageTitle="$pageTitle">
    <x-shop.account-layout active="orders">
        <div x-data="{
            flow: ['placed', 'paid', 'shipped', 'delivered'],
            expanded: null,
            statusColor(s) {
                return {
                    placed: 'bg-blue-light-50 text-blue-light-700 dark:bg-blue-light-500/15 dark:text-blue-light-500',
                    paid: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
                    shipped: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
                    delivered: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
                }[s];
            },
            fmtDate(iso) { return new Date(iso).toLocaleDateString($lang); },
            init() { this.expanded = $store.orders.orders[0]?.id ?? null; },
        }">
            <template x-if="$store.orders.orders.length === 0">
                <div class="surface-card rounded-2xl border">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="package" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('account.noOrders')"></h3>
                        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('account.noOrdersDesc')"></p>
                        <a href="{{ route('catalog') }}" class="mt-6 rounded-lg bg-brand-500 px-6 py-3 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('cart.continueShopping')"></a>
                    </div>
                </div>
            </template>

            <div x-show="$store.orders.orders.length > 0" class="space-y-4">
                <template x-for="o in $store.orders.orders" :key="o.id">
                    <div class="surface-card overflow-hidden rounded-2xl border">
                        <button type="button" @click="expanded = (expanded === o.id ? null : o.id)" class="flex w-full items-center justify-between gap-4 p-5 text-left">
                            <div>
                                <p class="font-semibold text-heading" x-text="o.id"></p>
                                <p class="text-xs text-muted">
                                    <span x-text="$t('account.orderDate')"></span>: <span x-text="fmtDate(o.createdAt)"></span> ·
                                    <span x-text="$t('account.orderItems', { count: o.items.length })"></span>
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium" :class="statusColor(o.status)" x-text="$t('account.orderStatus.' + o.status)"></span>
                                <span class="font-semibold text-heading" x-text="$price(o.total)"></span>
                                <span class="text-muted" x-html="expanded === o.id ? $chevDown : $chevRight"></span>
                            </div>
                        </button>

                        <div x-show="expanded === o.id" x-collapse>
                            <div class="border-t border-themed p-5">
                                <div class="mb-6">
                                    <p class="mb-3 text-sm font-medium text-heading" x-text="$t('account.timeline')"></p>
                                    <div class="flex items-center">
                                        <template x-for="(s, i) in flow" :key="s">
                                            <div class="flex items-center" :class="i < flow.length - 1 ? 'flex-1' : ''">
                                                <div class="flex flex-col items-center gap-1.5">
                                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs"
                                                        :class="i <= flow.indexOf(o.status) ? 'bg-success-500 text-white' : 'border border-themed text-muted'">
                                                        <span x-html="i <= flow.indexOf(o.status) ? $checkIcon : String(i + 1)"></span>
                                                    </span>
                                                    <span class="hidden text-[10px] text-muted sm:block" x-text="$t('account.orderStatus.' + s)"></span>
                                                </div>
                                                <span x-show="i < flow.length - 1" class="mx-2 h-px flex-1" :class="i < flow.indexOf(o.status) ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <template x-for="item in o.items" :key="item.id">
                                        <div class="flex items-center gap-3">
                                            <img :src="item.image" :alt="item.name" class="h-12 w-12 rounded-lg border border-themed object-cover" />
                                            <div class="flex-1 text-sm">
                                                <p class="text-heading" x-text="item.name"></p>
                                                <p class="text-xs text-muted" x-text="`×${item.qty}`"></p>
                                            </div>
                                            <span class="text-sm text-heading" x-text="$price(item.price * item.qty)"></span>
                                        </div>
                                    </template>
                                </div>
                                <p class="mt-4 flex items-center gap-1 text-xs text-muted">
                                    <x-icon name="map-pin" :size="13" />
                                    <span x-text="o.shippingAddress"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </x-shop.account-layout>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.magic('chevDown', () => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>');
            Alpine.magic('chevRight', () => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>');
            Alpine.magic('checkIcon', () => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>');
        });
    </script>
    @endpush
</x-layout.store>
