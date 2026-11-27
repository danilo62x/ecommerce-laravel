// ─── Catalog client logic — mirrors src/data/query.ts + CatalogView.tsx ──────
import i18n, { formatPrice, discountPercent } from './i18n.js';

const PER_PAGE = 9;

function searchProducts(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (p) =>
      p.name.toLowerCase().includes(q) ||
      p.description.toLowerCase().includes(q) ||
      p.brand.toLowerCase().includes(q) ||
      p.category.toLowerCase().includes(q)
  );
}

function filterProducts(list, f) {
  let out = list;
  if (f.query) out = searchProducts(out, f.query);
  if (f.category) out = out.filter((p) => p.category === f.category);
  if (f.brands && f.brands.length) out = out.filter((p) => f.brands.includes(p.brand));
  if (f.maxPrice != null) out = out.filter((p) => p.price <= f.maxPrice);
  if (f.minRating != null && f.minRating > 0) out = out.filter((p) => p.rating >= f.minRating);
  return out;
}

function sortProducts(list, sort) {
  const out = [...list];
  switch (sort) {
    case 'price-asc':
      return out.sort((a, b) => a.price - b.price);
    case 'price-desc':
      return out.sort((a, b) => b.price - a.price);
    case 'newest':
      return out.sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt));
    case 'rating':
      return out.sort((a, b) => b.rating - a.rating);
    case 'relevance':
    default:
      return out.sort((a, b) => Number(b.bestseller) - Number(a.bestseller) || b.rating - a.rating);
  }
}

function esc(s) {
  return String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

const ICONS = {
  cart: '<circle cx="9" cy="21" r="1.5"/><circle cx="19" cy="21" r="1.5"/><path d="M2.5 3h2l2.2 12.4a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 2-1.6L22 7H6"/>',
  heart: '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
};
function svg(name, size, extraCls = '') {
  const fill = name === 'heart-filled' ? 'currentColor' : 'none';
  const stroke = name === 'heart-filled' ? 'none' : 'currentColor';
  const body = ICONS[name === 'heart-filled' ? 'heart' : name] || '';
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="${fill}" stroke="${stroke}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 ${extraCls}">${body}</svg>`;
}

function starsHtml(rating, size = 14) {
  const pct = Math.max(0, Math.min(100, (rating / 5) * 100));
  const star = (filled) =>
    `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="${filled ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="${filled ? 0 : 1.5}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`;
  const five = (filled) => Array.from({ length: 5 }, () => star(filled)).join('');
  return `<span class="inline-flex items-center gap-1.5"><span class="relative inline-block" style="width:${size * 5}px;height:${size}px" aria-hidden><span class="absolute inset-0 flex text-gray-300 dark:text-gray-600">${five(false)}</span><span class="absolute inset-0 flex overflow-hidden text-warning-400" style="width:${pct}%">${five(true)}</span></span></span>`;
}

function priceTagHtml(price, priceOld, size = 'sm') {
  const cls = { sm: 'text-base', md: 'text-lg', lg: 'text-2xl' }[size] || 'text-lg';
  let html = `<span class="font-bold text-heading ${cls}">${esc(formatPrice(price, i18n.lang))}</span>`;
  if (priceOld && priceOld > price) {
    html += `<span class="text-sm text-muted line-through">${esc(formatPrice(priceOld, i18n.lang))}</span>`;
  }
  return `<div class="flex flex-wrap items-baseline gap-2">${html}</div>`;
}

// Shared card renderer (module scope) — used by catalog + wishlist grids.
function productCardHtml(p, layout) {
  const image = window.shopImg(p.slug, 0);
  const pct = discountPercent(p.price, p.priceOld);
  const out = p.stock === 0;
  const wished = (window.Alpine && Alpine.store('wishlist')) ? Alpine.store('wishlist').has(p.id) : false;
  const payload = JSON.stringify({
    productId: p.id, slug: p.slug, name: p.name, price: p.price, image,
    color: p.variants.colors[0] ?? null, size: p.variants.sizes[0] ?? null, stock: p.stock,
  });
  const t = (k) => i18n.t(k);

  if (layout === 'list') {
    return `<a href="/produto/${p.slug}" class="surface-card group flex gap-4 rounded-2xl border p-4 transition hover:shadow-theme-md">
      <div class="relative h-32 w-32 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
        <img src="${image}" alt="${esc(p.name)}" loading="lazy" class="h-full w-full object-cover" />
        ${pct > 0 ? `<span class="absolute left-2 top-2 rounded-full bg-error-500 px-2 py-0.5 text-xs font-semibold text-white">-${pct}%</span>` : ''}
      </div>
      <div class="flex flex-1 flex-col">
        <p class="text-xs font-medium uppercase tracking-wide text-muted">${esc(p.brand)}</p>
        <h3 class="mt-0.5 font-semibold text-heading group-hover:text-brand-600">${esc(p.name)}</h3>
        <div class="mt-1.5">${starsHtml(p.rating)}<span class="ml-1.5 text-sm text-muted">(${p.reviewsCount})</span></div>
        <p class="mt-2 line-clamp-2 text-sm text-muted">${esc(p.description)}</p>
        <div class="mt-auto flex items-center justify-between pt-3">
          ${priceTagHtml(p.price, p.priceOld)}
          <button type="button" data-add='${payload}' ${out ? 'disabled' : ''}
            class="js-quick-add flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
            ${svg('cart', 16)}<span>${esc(out ? t('product.outOfStock') : t('product.addToCart'))}</span>
          </button>
        </div>
      </div>
    </a>`;
  }

  return `<a href="/produto/${p.slug}" class="surface-card group flex h-full flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
    <div class="relative aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
      <img src="${image}" alt="${esc(p.name)}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
      <div class="absolute left-3 top-3 flex flex-col gap-1.5">
        ${pct > 0 ? `<span class="rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white">-${pct}%</span>` : ''}
        ${p.isNew ? `<span class="rounded-full bg-success-500 px-2.5 py-1 text-xs font-semibold text-white">${esc(t('common.new'))}</span>`
          : p.bestseller ? `<span class="rounded-full bg-brand-500 px-2.5 py-1 text-xs font-semibold text-white">${esc(t('common.bestseller'))}</span>` : ''}
      </div>
      <button type="button" data-wish="${p.id}" class="js-quick-wish absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-600 shadow-theme-sm backdrop-blur transition hover:text-error-500 dark:bg-gray-dark/90 dark:text-gray-300">
        ${svg(wished ? 'heart-filled' : 'heart', 18, wished ? 'text-error-500' : '')}
      </button>
      ${out
        ? `<div class="absolute inset-0 flex items-center justify-center bg-white/60 dark:bg-gray-900/60"><span class="rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white">${esc(t('product.outOfStock'))}</span></div>`
        : `<button type="button" data-add='${payload}' class="js-quick-add absolute inset-x-3 bottom-3 flex h-10 translate-y-2 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white opacity-0 shadow-theme-md transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">${svg('cart', 16)}<span>${esc(t('product.addToCart'))}</span></button>`}
    </div>
    <div class="flex flex-1 flex-col p-4">
      <p class="text-xs font-medium uppercase tracking-wide text-muted">${esc(p.brand)}</p>
      <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-heading group-hover:text-brand-600">${esc(p.name)}</h3>
      <div class="mt-2">${starsHtml(p.rating)}<span class="ml-1.5 text-sm text-muted">(${p.reviewsCount})</span></div>
      <div class="mt-3">${priceTagHtml(p.price, p.priceOld, 'sm')}</div>
    </div>
  </a>`;
}

// Delegated quick-add / quick-wish handling for x-html rendered cards.
function bindCardDelegation(Alpine, el, onWishToggle) {
  el.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.js-quick-add');
    if (addBtn) {
      e.preventDefault();
      if (addBtn.disabled) return;
      const data = JSON.parse(addBtn.getAttribute('data-add'));
      Alpine.store('cart').addItem(data, 1);
      Alpine.store('ui').notifySuccess(i18n.t('product.addedToCart'));
      Alpine.store('ui').openCartDrawer();
      return;
    }
    const wishBtn = e.target.closest('.js-quick-wish');
    if (wishBtn) {
      e.preventDefault();
      const id = Number(wishBtn.getAttribute('data-wish'));
      Alpine.store('wishlist').toggle(id);
      const wished = Alpine.store('wishlist').has(id);
      wishBtn.innerHTML = svg(wished ? 'heart-filled' : 'heart', 18, wished ? 'text-error-500' : '');
      if (onWishToggle) onWishToggle(id);
    }
  });
}

export function registerWishlist(Alpine) {
  Alpine.data('wishlistView', () => ({
    get items() {
      const ids = Alpine.store('wishlist').ids;
      return (window.SHOP ? window.SHOP.products : []).filter((p) => ids.includes(p.id));
    },
    cardHtml(p) {
      return productCardHtml(p, 'grid');
    },
    init() {
      // When unwishing from the grid, the item should drop out — re-render via reactivity
      // happens automatically since `items` reads the wishlist store length.
      bindCardDelegation(Alpine, this.$el);
    },
  }));
}

export function registerCatalog(Alpine) {
  Alpine.data('catalogView', (opts) => ({
    fixedCategory: opts.fixedCategory || null,
    query: opts.query || null,
    sort: opts.initialSort || 'relevance',
    page: 1,
    view: 'grid',
    mobileFilters: false,
    filters: {
      category: opts.fixedCategory || '',
      brands: [],
      maxPrice: (window.SHOP && window.SHOP.priceBounds.max) || 1000,
      minRating: 0,
    },

    get bounds() {
      return (window.SHOP && window.SHOP.priceBounds) || { min: 0, max: 1000 };
    },
    get allBrands() {
      return (window.SHOP && window.SHOP.brands) || [];
    },
    get allCategories() {
      return (window.SHOP && window.SHOP.categories) || [];
    },
    get filtered() {
      const list = filterProducts(window.SHOP.products, {
        query: this.query,
        category: this.fixedCategory || this.filters.category || undefined,
        brands: this.filters.brands,
        maxPrice: this.filters.maxPrice,
        minRating: this.filters.minRating || undefined,
      });
      return sortProducts(list, this.sort);
    },
    get totalPages() {
      return Math.ceil(this.filtered.length / PER_PAGE);
    },
    get current() {
      return Math.min(this.page, Math.max(1, this.totalPages));
    },
    get pageItems() {
      const start = (this.current - 1) * PER_PAGE;
      return this.filtered.slice(start, start + PER_PAGE);
    },
    get pageNumbers() {
      const pages = [];
      for (let i = 1; i <= this.totalPages; i++) {
        if (i === 1 || i === this.totalPages || (i >= this.page - 1 && i <= this.page + 1)) pages.push(i);
        else if (pages[pages.length - 1] !== '...') pages.push('...');
      }
      return pages;
    },

    goTo(p) {
      if (p < 1 || p > this.totalPages) return;
      this.page = p;
    },
    setSort(s) {
      this.sort = s;
      this.page = 1;
    },
    toggleBrand(b) {
      const i = this.filters.brands.indexOf(b);
      if (i === -1) this.filters.brands.push(b);
      else this.filters.brands.splice(i, 1);
      this.page = 1;
    },
    setCategory(slug) {
      this.filters.category = slug;
      this.page = 1;
    },
    setMaxPrice(v) {
      this.filters.maxPrice = Number(v);
      this.page = 1;
    },
    setMinRating(r) {
      this.filters.minRating = this.filters.minRating === r ? 0 : r;
      this.page = 1;
    },
    clearFilters() {
      this.filters = {
        category: this.fixedCategory ? this.filters.category : '',
        brands: [],
        maxPrice: this.bounds.max,
        minRating: 0,
      };
      this.page = 1;
    },
    fmtPriceShort(v) {
      const map = { 'pt-BR': ['pt-BR', 'BRL'], en: ['en-US', 'USD'], es: ['es-ES', 'EUR'] };
      const [loc, cur] = map[i18n.lang] || map['pt-BR'];
      return new Intl.NumberFormat(loc, { style: 'currency', currency: cur, maximumFractionDigits: 0 }).format(v);
    },

    cardHtml(p, layout) {
      return productCardHtml(p, layout);
    },

    init() {
      bindCardDelegation(Alpine, this.$el);
    },
  }));
}
