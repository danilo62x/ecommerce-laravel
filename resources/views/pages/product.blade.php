@php($p = $product)
@php($outOfStock = $p['stock'] === 0)
@php($cartPayload = [
    'productId' => $p['id'], 'slug' => $p['slug'], 'name' => $p['name'], 'price' => $p['price'],
    'image' => $images[0], 'color' => $p['variants']['colors'][0] ?? null, 'size' => $p['variants']['sizes'][0] ?? null,
    'stock' => $p['stock'],
])
<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="{
            images: @js($images),
            activeImg: 0,
            color: @js($p['variants']['colors'][0] ?? null),
            size: @js($p['variants']['sizes'][0] ?? null),
            qty: 1,
            tab: 'description',
            outOfStock: {{ $outOfStock ? 'true' : 'false' }},
            stock: {{ $p['stock'] }},
            get wished() { return $store.wishlist.has({{ $p['id'] }}); },
            add() {
                if (this.outOfStock) return;
                $store.cart.addItem({
                    productId: {{ $p['id'] }}, slug: @js($p['slug']), name: @js($p['name']),
                    price: {{ $p['price'] }}, image: this.images[0], color: this.color, size: this.size, stock: this.stock,
                }, this.qty);
                $store.ui.notifySuccess($t('product.addedToCart'));
                $store.ui.openCartDrawer();
            },
        }">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'common.products', 'to' => route('catalog')],
            ['labelKey' => 'categories.' . $p['category'] . '.name', 'to' => route('category', $p['category'])],
            ['label' => $p['name']],
        ]" />

        <div class="mt-6 grid gap-10 lg:grid-cols-2">
            {{-- Gallery --}}
            <div>
                <div class="overflow-hidden rounded-2xl border border-themed bg-gray-100 dark:bg-gray-800">
                    <img :src="images[activeImg]" alt="{{ $p['name'] }}" class="aspect-square w-full object-cover" />
                </div>
                <div class="mt-4 grid grid-cols-4 gap-3">
                    <template x-for="(img, i) in images" :key="i">
                        <button type="button" @click="activeImg = i"
                            class="overflow-hidden rounded-xl border-2 transition"
                            :class="i === activeImg ? 'border-brand-500' : 'border-themed hover:border-brand-300'">
                            <img :src="img" :alt="`{{ $p['name'] }} ${i + 1}`" class="aspect-square w-full object-cover" />
                        </button>
                    </template>
                </div>
            </div>

            {{-- Info --}}
            <div>
                <p class="text-sm font-medium uppercase tracking-wide text-muted">{{ $p['brand'] }}</p>
                <h1 class="mt-1 text-2xl font-bold text-heading sm:text-3xl">{{ $p['name'] }}</h1>
                <div class="mt-3 flex items-center gap-3">
                    <x-shop.rating-stars :rating="$p['rating']" :showValue="true" />
                    <span class="text-sm text-muted" x-text="$t('product.reviews', { count: {{ $p['reviewsCount'] }} })"></span>
                </div>

                <div class="mt-5">
                    <x-shop.price-tag :price="$p['price']" :priceOld="$p['priceOld']" size="lg" :showBadge="true" />
                </div>

                @if ($outOfStock)
                    <span class="mt-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500">
                        <x-icon name="x" :size="14" /><span x-text="$t('product.outOfStock')"></span>
                    </span>
                @elseif ($p['stock'] <= 10)
                    <span class="mt-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                        <x-icon name="check" :size="14" /><span x-text="$t('product.lowStock', { count: {{ $p['stock'] }} })"></span>
                    </span>
                @else
                    <span class="mt-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500">
                        <x-icon name="check" :size="14" /><span x-text="$t('product.inStock')"></span>
                    </span>
                @endif

                {{-- Colors --}}
                @if (count($p['variants']['colors']) > 0)
                    <div class="mt-6">
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('product.color')"></p>
                        <div class="flex gap-2">
                            @foreach ($p['variants']['colors'] as $c)
                                <button type="button" @click="color = @js($c)" aria-label="{{ $c }}"
                                    class="h-9 w-9 rounded-full border-2 transition"
                                    :class="color === @js($c) ? 'border-brand-500 ring-2 ring-brand-200' : 'border-themed'"
                                    style="background-color: {{ $c }}"></button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Sizes --}}
                @if (count($p['variants']['sizes']) > 0)
                    <div class="mt-6">
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('product.size')"></p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($p['variants']['sizes'] as $s)
                                <button type="button" @click="size = @js($s)"
                                    class="flex h-10 min-w-12 items-center justify-center rounded-lg border px-3 text-sm font-medium transition"
                                    :class="size === @js($s) ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'border-themed text-body hover:border-brand-300'">{{ $s }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Quantity + actions --}}
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center rounded-lg border border-themed">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1" aria-label="-"
                            class="flex h-10 w-10 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40">
                            <x-icon name="minus" :size="16" />
                        </button>
                        <span class="min-w-10 text-center text-sm font-medium text-heading" x-text="qty"></span>
                        <button type="button" @click="qty = Math.min(Math.max(1, stock), qty + 1)" :disabled="qty >= Math.max(1, stock)" aria-label="+"
                            class="flex h-10 w-10 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40">
                            <x-icon name="plus" :size="16" />
                        </button>
                    </div>
                    <button type="button" @click="add()" @if($outOfStock) disabled @endif
                        class="flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                        <x-icon name="cart" :size="18" />
                        <span x-text="$t('product.addToCart')"></span>
                    </button>
                    <button type="button" @click="$store.wishlist.toggle({{ $p['id'] }})"
                        :aria-label="wished ? $t('product.removeFromWishlist') : $t('product.addToWishlist')"
                        class="flex h-12 w-12 items-center justify-center rounded-lg border border-themed text-body transition hover:text-error-500">
                        <template x-if="!wished"><x-icon name="heart" :size="20" /></template>
                        <template x-if="wished"><x-icon name="heart-filled" :size="20" class="text-error-500" /></template>
                    </button>
                </div>

                {{-- Trust row --}}
                <div class="mt-7 grid grid-cols-3 gap-3 border-t border-themed pt-6 text-center">
                    @foreach ([['truck', 'home.benefits.shippingTitle'], ['shield-check', 'home.benefits.secureTitle'], ['refresh', 'home.benefits.returnTitle']] as $b)
                        <div class="flex flex-col items-center gap-1.5">
                            <x-icon :name="$b[0]" :size="22" class="text-brand-500" />
                            <span class="text-xs text-muted" x-text="$t('{{ $b[1] }}')"></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-14">
            <div class="flex gap-1 border-b border-themed">
                @foreach (['description', 'specs', 'reviews'] as $tb)
                    <button type="button" @click="tab = '{{ $tb }}'"
                        class="-mb-px border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="tab === '{{ $tb }}' ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'"
                        x-text="$t('product.tabs.{{ $tb }}')"></button>
                @endforeach
            </div>

            <div class="py-6">
                <div x-show="tab === 'description'">
                    <p class="max-w-3xl text-sm leading-relaxed text-body">{{ $p['description'] }}</p>
                </div>

                <div x-show="tab === 'specs'" x-cloak>
                    <div class="max-w-2xl overflow-hidden rounded-xl border border-themed">
                        <table class="w-full text-sm">
                            <tbody>
                                @foreach ($p['specs'] as $i => $spec)
                                    <tr class="{{ $i % 2 ? 'bg-gray-50 dark:bg-gray-900/40' : '' }}">
                                        <td class="w-1/3 px-4 py-3 font-medium text-heading">{{ $spec['label'] }}</td>
                                        <td class="px-4 py-3 text-body">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="tab === 'reviews'" x-cloak>
                    <div class="max-w-3xl space-y-5">
                        @foreach ($p['reviews'] as $r)
                            <div class="surface-card rounded-xl border p-5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 font-semibold text-brand-600 dark:bg-brand-500/15">{{ mb_substr($r['author'], 0, 1) }}</span>
                                        <div>
                                            <p class="text-sm font-medium text-heading">{{ $r['author'] }}</p>
                                            <p class="text-xs text-muted">{{ $r['date'] }}</p>
                                        </div>
                                    </div>
                                    <x-shop.rating-stars :rating="$r['rating']" :size="14" />
                                </div>
                                <p class="mt-3 text-sm text-body">{{ $r['comment'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Related --}}
        @if (count($related) > 0)
            <div class="mt-14">
                <x-shop.section-header titleKey="product.related" />
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($related as $rp)
                        <x-shop.product-card :product="$rp" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layout.store>
