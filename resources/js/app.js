import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatPrice, discountPercent } from './i18n.js';
import { registerCatalog, registerWishlist } from './catalog.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);
registerCatalog(Alpine);
registerWishlist(Alpine);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

// Cart item key — MUST match React: [productId, color, size].join('|')
function itemKey(productId, color, size) {
  return [productId, color ?? '', size ?? ''].join('|');
}

const COUPONS = {
  DEMO10: { code: 'DEMO10', percent: 0.1 },
  LOJA20: { code: 'LOJA20', percent: 0.2 },
};
const FREE_SHIPPING_THRESHOLD = 299;
const FLAT_SHIPPING = 24.9;

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('price', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatPrice(value, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store (theme, cart drawer, toasts) — key: shop-ui ────────────────────
Alpine.store('ui', {
  darkMode: load('shop-ui', {}).darkMode ?? false,
  cartDrawerOpen: false,
  mobileMenuOpen: false,
  toasts: [],
  _toastId: 0,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('shop-ui', { darkMode: this.darkMode });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  openCartDrawer() {
    this.cartDrawerOpen = true;
  },
  closeCartDrawer() {
    this.cartDrawerOpen = false;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 3500) {
    const id = ++this._toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
});

// ─── Cart store — key: shop-cart ─────────────────────────────────────────────
Alpine.store('cart', {
  items: load('shop-cart', { items: [], coupon: null }).items ?? [],
  coupon: load('shop-cart', { items: [], coupon: null }).coupon ?? null,

  init() {
    Alpine.effect(() => {
      // touch reactive props so persistence runs on change
      this.items.map((i) => i.qty);
      this.coupon;
      save('shop-cart', { items: this.items, coupon: this.coupon });
    });
  },

  addItem(item, qty = 1) {
    const id = itemKey(item.productId, item.color, item.size);
    const existing = this.items.find((i) => i.id === id);
    if (existing) {
      existing.qty = Math.min(existing.stock, existing.qty + qty);
    } else {
      this.items.push({ ...item, id, qty: Math.min(item.stock, qty) });
    }
  },
  removeItem(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(id, qty) {
    const item = this.items.find((i) => i.id === id);
    if (item) item.qty = Math.max(1, Math.min(item.stock, qty));
  },
  increment(id) {
    const item = this.items.find((i) => i.id === id);
    if (item) this.setQty(id, item.qty + 1);
  },
  decrement(id) {
    const item = this.items.find((i) => i.id === id);
    if (item) this.setQty(id, item.qty - 1);
  },
  clear() {
    this.items = [];
    this.coupon = null;
  },
  applyCoupon(code) {
    const found = COUPONS[(code || '').trim().toUpperCase()];
    if (!found) return false;
    this.coupon = found;
    return true;
  },
  removeCoupon() {
    this.coupon = null;
  },
  get count() {
    return this.items.reduce((sum, i) => sum + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((sum, i) => sum + i.price * i.qty, 0);
  },
  get discount() {
    return this.coupon ? this.subtotal * this.coupon.percent : 0;
  },
  get shipping() {
    const sub = this.subtotal;
    if (sub === 0 || sub >= FREE_SHIPPING_THRESHOLD) return 0;
    return FLAT_SHIPPING;
  },
  get total() {
    return Math.max(0, this.subtotal - this.discount + this.shipping);
  },
  get freeShippingThreshold() {
    return FREE_SHIPPING_THRESHOLD;
  },
});

// ─── Wishlist store — key: shop-wishlist ─────────────────────────────────────
Alpine.store('wishlist', {
  ids: load('shop-wishlist', { ids: [] }).ids ?? [],

  init() {
    Alpine.effect(() => {
      this.ids.length;
      save('shop-wishlist', { ids: this.ids });
    });
  },
  toggle(id) {
    const i = this.ids.indexOf(id);
    if (i === -1) this.ids.push(id);
    else this.ids.splice(i, 1);
  },
  has(id) {
    return this.ids.includes(id);
  },
  remove(id) {
    const i = this.ids.indexOf(id);
    if (i !== -1) this.ids.splice(i, 1);
  },
  clear() {
    this.ids = [];
  },
  get count() {
    return this.ids.length;
  },
});

// ─── Auth store — key: shop-auth (client mirror; server holds session too) ───
let addressId = 100;
Alpine.store('auth', {
  user: load('shop-auth', { user: null }).user ?? null,

  init() {
    Alpine.effect(() => {
      this.user;
      save('shop-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  // Used on login/register success (server redirects; this keeps the client in sync).
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  addAddress(address) {
    if (!this.user) return;
    const id = ++addressId;
    const isFirst = this.user.addresses.length === 0;
    this.user.addresses.push({ ...address, id, isDefault: isFirst || !!address.isDefault });
  },
  updateAddress(id, patch) {
    if (!this.user) return;
    const a = this.user.addresses.find((x) => x.id === id);
    if (a) Object.assign(a, patch);
  },
  removeAddress(id) {
    if (!this.user) return;
    const i = this.user.addresses.findIndex((x) => x.id === id);
    if (i !== -1) this.user.addresses.splice(i, 1);
  },
});

// ─── Orders store — key: shop-orders ─────────────────────────────────────────
function genOrderId() {
  const n = Math.floor(100000 + Math.random() * 900000);
  return `LJ-${n}`;
}
Alpine.store('orders', {
  orders: load('shop-orders', { orders: [], lastOrderId: null }).orders ?? [],
  lastOrderId: load('shop-orders', { orders: [], lastOrderId: null }).lastOrderId ?? null,

  init() {
    Alpine.effect(() => {
      this.orders.length;
      this.lastOrderId;
      save('shop-orders', { orders: this.orders, lastOrderId: this.lastOrderId });
    });
  },
  placeOrder(order) {
    const id = genOrderId();
    const full = {
      ...order,
      id,
      createdAt: new Date().toISOString(),
      status: order.payment === 'card' ? 'paid' : 'placed',
    };
    this.orders.unshift(full);
    this.lastOrderId = id;
    return id;
  },
  getOrder(id) {
    return this.orders.find((o) => o.id === id);
  },
  get lastOrder() {
    return this.lastOrderId ? this.getOrder(this.lastOrderId) : undefined;
  },
});

// Curated Unsplash set — produtos variados (eletrônicos, moda, acessórios, casa). IDs verificados.
const _IMG_PRODUCTS = [
  '1523275335684-37898b6baf30', '1491553895911-0055eca6402d', '1542291026-7eec264c27ff',
  '1585386959984-a4155224a1ad', '1560769629-975ec94e6a86', '1608231387042-66d1773070a5',
  '1441986300917-64674bd600d8', '1526170375885-4d8ecf77b99f', '1572635196237-14b3f281503f',
  '1503341504253-dff4815485f1', '1504204267155-aaad8e81290d',
];
function _imgHash(s) { s = String(s); var h = 0; for (var k = 0; k < s.length; k++) h = (h * 31 + s.charCodeAt(k)) >>> 0; return h; }
function _unsplash(id, w, h) { return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; }
window.shopImg = (slug, i = 0) => _unsplash(_IMG_PRODUCTS[_imgHash(`${slug}-${i}`) % _IMG_PRODUCTS.length], 600, 600);

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
window.shopHelpers = {
  itemKey,
  formatPrice: (v) => formatPrice(v, i18n.lang),
  discountPercent,
  productImage: window.shopImg,
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
