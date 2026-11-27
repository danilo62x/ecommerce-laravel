<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="{
            code: '',
            apply() {
                if (!this.code.trim()) return;
                if ($store.cart.applyCoupon(this.code)) {
                    $store.ui.notify($t('cart.couponApplied', { code: this.code.trim().toUpperCase() }), 'success');
                    this.code = '';
                } else {
                    $store.ui.notify($t('cart.couponInvalid'), 'error');
                }
            },
            get remainingFree() { return $store.cart.freeShippingThreshold - $store.cart.subtotal; },
        }">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'cart.title'],
        ]" />
        <h1 class="mb-8 mt-4 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('cart.title')"></h1>

        {{-- Empty --}}
        <template x-if="$store.cart.items.length === 0">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="cart" :size="28" />
                </span>
                <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('cart.empty')"></h3>
                <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                <a href="{{ route('catalog') }}" class="mt-6 rounded-lg bg-brand-500 px-6 py-3 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('cart.continueShopping')"></a>
            </div>
        </template>

        <template x-if="$store.cart.items.length > 0">
            <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
                {{-- Items --}}
                <div class="space-y-4">
                    <div x-show="remainingFree > 0" class="flex items-center gap-2 rounded-xl border border-themed bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                        <x-icon name="truck" :size="18" />
                        <span x-text="$t('cart.freeShippingHint', { amount: $price(remainingFree) })"></span>
                    </div>
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="surface-card flex gap-4 rounded-2xl border p-4">
                            <a :href="`/produto/${item.slug}`" class="shrink-0">
                                <img :src="item.image" :alt="item.name" class="h-24 w-24 rounded-xl border border-themed object-cover sm:h-28 sm:w-28" />
                            </a>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between gap-3">
                                    <div>
                                        <a :href="`/produto/${item.slug}`" class="font-medium text-heading hover:text-brand-600" x-text="item.name"></a>
                                        <p x-show="item.color || item.size" class="mt-1 text-xs text-muted" x-text="[item.size, item.color].filter(Boolean).join(' · ')"></p>
                                    </div>
                                    <button type="button" @click="$store.cart.removeItem(item.id); $store.ui.notify($t('cart.removed'), 'info')"
                                        :aria-label="$t('common.remove')" class="h-fit text-gray-400 hover:text-error-500">
                                        <x-icon name="trash" :size="18" />
                                    </button>
                                </div>
                                <div class="mt-auto flex items-center justify-between pt-3">
                                    <div class="inline-flex items-center rounded-lg border border-themed">
                                        <button type="button" @click="$store.cart.setQty(item.id, item.qty - 1)" :disabled="item.qty <= 1"
                                            class="flex h-10 w-10 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40" aria-label="-"><x-icon name="minus" :size="16" /></button>
                                        <span class="min-w-10 text-center text-sm font-medium text-heading" x-text="item.qty"></span>
                                        <button type="button" @click="$store.cart.setQty(item.id, item.qty + 1)" :disabled="item.qty >= item.stock"
                                            class="flex h-10 w-10 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40" aria-label="+"><x-icon name="plus" :size="16" /></button>
                                    </div>
                                    <span class="font-semibold text-heading" x-text="$price(item.price * item.qty)"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700">
                        <x-icon name="arrow-left" :size="16" /><span x-text="$t('cart.continueShopping')"></span>
                    </a>
                </div>

                {{-- Summary --}}
                <div>
                    <div class="surface-card sticky top-32 rounded-2xl border p-6">
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('cart.summary')"></h2>

                        <div class="mt-5">
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('cart.coupon')"></label>
                            <template x-if="$store.cart.coupon">
                                <div class="flex items-center justify-between rounded-lg border border-success-200 bg-success-50 px-3 py-2.5 text-sm dark:border-success-500/30 dark:bg-success-500/10">
                                    <span class="font-medium text-success-700 dark:text-success-500" x-text="$store.cart.coupon.code"></span>
                                    <button type="button" @click="$store.cart.removeCoupon()" class="text-success-700 hover:text-error-500"><x-icon name="x" :size="16" /></button>
                                </div>
                            </template>
                            <template x-if="!$store.cart.coupon">
                                <div class="flex gap-2">
                                    <input x-model="code" :placeholder="$t('cart.couponPlaceholder')"
                                        class="h-10 flex-1 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                                    <button type="button" @click="apply()"
                                        class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('cart.couponApply')"></button>
                                </div>
                            </template>
                            <p class="mt-1.5 text-xs text-muted" x-text="$t('cart.couponHint')"></p>
                        </div>

                        <div class="mt-5 space-y-3 border-t border-themed pt-5 text-sm">
                            <div class="flex justify-between text-body">
                                <span x-text="$t('cart.subtotal')"></span>
                                <span x-text="$price($store.cart.subtotal)"></span>
                            </div>
                            <div x-show="$store.cart.discount > 0" class="flex justify-between text-success-600">
                                <span x-text="$t('cart.discount')"></span>
                                <span x-text="'-' + $price($store.cart.discount)"></span>
                            </div>
                            <div class="flex justify-between text-body">
                                <span x-text="$t('cart.shipping')"></span>
                                <span x-text="$store.cart.shipping === 0 ? $t('cart.shippingFree') : $price($store.cart.shipping)"></span>
                            </div>
                            <div class="flex justify-between border-t border-themed pt-3 text-base font-bold text-heading">
                                <span x-text="$t('cart.total')"></span>
                                <span x-text="$price($store.cart.total)"></span>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}" class="mt-6 flex h-12 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <span x-text="$t('cart.checkout')"></span>
                            <x-icon name="arrow-right" :size="18" />
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-layout.store>
