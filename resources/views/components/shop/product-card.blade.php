@props(['product', 'layout' => 'grid'])
@php($p = $product)
@php($image = \App\Support\ShopData::productImages($p['slug'], 1)[0])
@php($discount = ($p['priceOld'] && $p['priceOld'] > $p['price']) ? (int) round((($p['priceOld'] - $p['price']) / $p['priceOld']) * 100) : 0)
@php($outOfStock = $p['stock'] === 0)
@php($cartPayload = [
    'productId' => $p['id'], 'slug' => $p['slug'], 'name' => $p['name'], 'price' => $p['price'],
    'image' => $image, 'color' => $p['variants']['colors'][0] ?? null, 'size' => $p['variants']['sizes'][0] ?? null,
    'stock' => $p['stock'],
])

<div x-data="{
        product: @js($cartPayload),
        get wished() { return $store.wishlist.has({{ $p['id'] }}); },
        quickAdd() {
            if ({{ $outOfStock ? 'true' : 'false' }}) return;
            $store.cart.addItem(this.product, 1);
            $store.ui.notifySuccess($t('product.addedToCart'));
            $store.ui.openCartDrawer();
        },
        toggleWish() { $store.wishlist.toggle({{ $p['id'] }}); },
    }"
    {{ $attributes }}>
@if ($layout === 'list')
    <a href="{{ route('product', $p['slug']) }}"
        class="surface-card group flex gap-4 rounded-2xl border p-4 transition hover:shadow-theme-md">
        <div class="relative h-32 w-32 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
            <img src="{{ $image }}" alt="{{ $p['name'] }}" loading="lazy" class="h-full w-full object-cover" />
            @if ($discount > 0)
                <span class="absolute left-2 top-2 rounded-full bg-error-500 px-2 py-0.5 text-xs font-semibold text-white">-{{ $discount }}%</span>
            @endif
        </div>
        <div class="flex flex-1 flex-col">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">{{ $p['brand'] }}</p>
            <h3 class="mt-0.5 font-semibold text-heading group-hover:text-brand-600">{{ $p['name'] }}</h3>
            <x-shop.rating-stars :rating="$p['rating']" :count="$p['reviewsCount']" class="mt-1.5" />
            <p class="mt-2 line-clamp-2 text-sm text-muted">{{ $p['description'] }}</p>
            <div class="mt-auto flex items-center justify-between pt-3">
                <x-shop.price-tag :price="$p['price']" :priceOld="$p['priceOld']" />
                <button type="button" @click.prevent="quickAdd()" @if($outOfStock) disabled @endif
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                    <x-icon name="cart" :size="16" />
                    <span x-text="$t('{{ $outOfStock ? 'product.outOfStock' : 'product.addToCart' }}')"></span>
                </button>
            </div>
        </div>
    </a>
@else
    <a href="{{ route('product', $p['slug']) }}"
        class="surface-card group flex h-full flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
        <div class="relative aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
            <img src="{{ $image }}" alt="{{ $p['name'] }}" loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
            <div class="absolute left-3 top-3 flex flex-col gap-1.5">
                @if ($discount > 0)
                    <span class="rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white">-{{ $discount }}%</span>
                @endif
                @if ($p['isNew'])
                    <span class="rounded-full bg-success-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('common.new')"></span>
                @elseif ($p['bestseller'])
                    <span class="rounded-full bg-brand-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('common.bestseller')"></span>
                @endif
            </div>
            <button type="button" @click.prevent="toggleWish()"
                :aria-label="wished ? $t('product.removeFromWishlist') : $t('product.addToWishlist')"
                class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-600 shadow-theme-sm backdrop-blur transition hover:text-error-500 dark:bg-gray-dark/90 dark:text-gray-300">
                <template x-if="!wished"><x-icon name="heart" :size="18" /></template>
                <template x-if="wished"><x-icon name="heart-filled" :size="18" class="text-error-500" /></template>
            </button>
            @if ($outOfStock)
                <div class="absolute inset-0 flex items-center justify-center bg-white/60 dark:bg-gray-900/60">
                    <span class="rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white" x-text="$t('product.outOfStock')"></span>
                </div>
            @else
                <button type="button" @click.prevent="quickAdd()"
                    class="absolute inset-x-3 bottom-3 flex h-10 translate-y-2 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white opacity-0 shadow-theme-md transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                    <x-icon name="cart" :size="16" />
                    <span x-text="$t('product.addToCart')"></span>
                </button>
            @endif
        </div>
        <div class="flex flex-1 flex-col p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">{{ $p['brand'] }}</p>
            <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-heading group-hover:text-brand-600">{{ $p['name'] }}</h3>
            <x-shop.rating-stars :rating="$p['rating']" :count="$p['reviewsCount']" :size="14" class="mt-2" />
            <div class="mt-3">
                <x-shop.price-tag :price="$p['price']" :priceOld="$p['priceOld']" size="sm" />
            </div>
        </div>
    </a>
@endif
</div>
