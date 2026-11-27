<x-layout.store :pageTitle="$pageTitle">
    <x-shop.account-layout active="wishlist">
        <div class="space-y-5" x-data="wishlistView()">
            <h2 class="text-lg font-semibold text-heading" x-text="$t('account.wishlist')"></h2>

            <template x-if="items.length === 0">
                <div class="surface-card rounded-2xl border">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="heart" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('account.emptyWishlist')"></h3>
                        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('account.emptyWishlistDesc')"></p>
                        <a href="{{ route('catalog') }}" class="mt-6 rounded-lg bg-brand-500 px-6 py-3 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('cart.continueShopping')"></a>
                    </div>
                </div>
            </template>

            <div x-show="items.length > 0" class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <template x-for="p in items" :key="p.id">
                    <div x-html="cardHtml(p)"></div>
                </template>
            </div>
        </div>
    </x-shop.account-layout>
</x-layout.store>
