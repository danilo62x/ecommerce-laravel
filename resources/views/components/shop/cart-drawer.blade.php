<div x-data x-cloak class="fixed inset-0 z-[60]" :class="$store.ui.cartDrawerOpen ? '' : 'pointer-events-none'"
    :aria-hidden="(!$store.ui.cartDrawerOpen).toString()"
    @keydown.escape.window="$store.ui.closeCartDrawer()">
    <div class="absolute inset-0 bg-gray-900/40 transition-opacity"
        :class="$store.ui.cartDrawerOpen ? 'opacity-100' : 'opacity-0'"
        @click="$store.ui.closeCartDrawer()"></div>

    <aside role="dialog" :aria-label="$t('cart.drawerTitle')"
        class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="$store.ui.cartDrawerOpen ? 'translate-x-0' : 'translate-x-full'">
        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-heading">
                <x-icon name="cart" :size="20" />
                <span x-text="$t('cart.drawerTitle')"></span>
            </h2>
            <button type="button" @click="$store.ui.closeCartDrawer()" :aria-label="$t('common.close')"
                class="flex h-9 w-9 items-center justify-center rounded-full text-muted hover:text-heading">
                <x-icon name="x" :size="20" />
            </button>
        </div>

        {{-- empty --}}
        <div x-show="$store.cart.items.length === 0" class="flex flex-1 items-center justify-center">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="cart" :size="28" />
                </span>
                <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('cart.empty')"></h3>
                <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                <button type="button" @click="$store.ui.closeCartDrawer()"
                    class="mt-6 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('cart.continueShopping')"></button>
            </div>
        </div>

        {{-- items --}}
        <template x-if="$store.cart.items.length > 0">
            <div class="flex flex-1 flex-col overflow-hidden">
                <div class="flex-1 space-y-4 overflow-y-auto px-5 py-4">
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="flex gap-3">
                            <a :href="`/produto/${item.slug}`" @click="$store.ui.closeCartDrawer()" class="shrink-0">
                                <img :src="item.image" :alt="item.name" class="h-20 w-20 rounded-xl border border-themed object-cover" />
                            </a>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between gap-2">
                                    <a :href="`/produto/${item.slug}`" @click="$store.ui.closeCartDrawer()"
                                        class="line-clamp-2 text-sm font-medium text-heading hover:text-brand-600" x-text="item.name"></a>
                                    <button type="button" @click="$store.cart.removeItem(item.id)" :aria-label="$t('common.remove')"
                                        class="text-gray-400 hover:text-error-500">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </div>
                                <p x-show="item.color || item.size" class="mt-0.5 text-xs text-muted"
                                    x-text="[item.size, item.color].filter(Boolean).join(' · ')"></p>
                                <div class="mt-auto flex items-center justify-between pt-2">
                                    <div class="inline-flex items-center rounded-lg border border-themed">
                                        <button type="button" @click="$store.cart.setQty(item.id, item.qty - 1)" :disabled="item.qty <= 1"
                                            class="flex h-8 w-8 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40" aria-label="-">
                                            <x-icon name="minus" :size="16" />
                                        </button>
                                        <span class="min-w-8 text-center text-sm font-medium text-heading" x-text="item.qty"></span>
                                        <button type="button" @click="$store.cart.setQty(item.id, item.qty + 1)" :disabled="item.qty >= item.stock"
                                            class="flex h-8 w-8 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40" aria-label="+">
                                            <x-icon name="plus" :size="16" />
                                        </button>
                                    </div>
                                    <span class="text-sm font-semibold text-heading" x-text="$price(item.price * item.qty)"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="border-t border-themed px-5 py-4">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="text-sm text-muted" x-text="$t('cart.subtotal')"></span>
                        <span class="text-lg font-bold text-heading" x-text="$price($store.cart.subtotal)"></span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('checkout') }}" @click="$store.ui.closeCartDrawer()"
                            class="flex h-11 items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600"
                            x-text="$t('cart.checkout')"></a>
                        <a href="{{ route('cart') }}" @click="$store.ui.closeCartDrawer()"
                            class="flex h-11 items-center justify-center rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                            x-text="$t('cart.viewCart')"></a>
                    </div>
                </div>
            </div>
        </template>
    </aside>
</div>
