@php($currentUser = session('user'))
@php($addr = $currentUser['addresses'][0] ?? [])
<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="checkout({
            user: @js($currentUser),
            address: @js($addr ?: null),
        })">

        {{-- Empty cart guard --}}
        <template x-if="$store.cart.items.length === 0">
            <div class="mx-auto max-w-3xl py-16">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="cart" :size="28" /></span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('cart.empty')"></h3>
                    <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                    <a href="{{ route('catalog') }}" class="mt-6 rounded-lg bg-brand-500 px-6 py-3 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('cart.continueShopping')"></a>
                </div>
            </div>
        </template>

        <template x-if="$store.cart.items.length > 0">
            <div>
                <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('checkout.title')"></h1>

                {{-- Stepper --}}
                <div class="mt-6 flex items-center">
                    <template x-for="(s, i) in steps" :key="s">
                        <div class="flex items-center" :class="i < steps.length - 1 ? 'flex-1' : ''">
                            <div class="flex items-center gap-2">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold transition"
                                    :class="i < stepIndex ? 'bg-success-500 text-white' : (i === stepIndex ? 'bg-brand-500 text-white' : 'border border-themed text-muted')">
                                    <template x-if="i < stepIndex"><x-icon name="check" :size="16" /></template>
                                    <template x-if="i >= stepIndex"><span x-text="i + 1"></span></template>
                                </span>
                                <span class="hidden text-sm font-medium sm:block" :class="i === stepIndex ? 'text-heading' : 'text-muted'"
                                    x-text="$t('checkout.steps.' + s)"></span>
                            </div>
                            <span x-show="i < steps.length - 1" class="mx-3 h-px flex-1" :class="i < stepIndex ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'"></span>
                        </div>
                    </template>
                </div>

                <form @submit.prevent="next()" class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
                    <div class="surface-card rounded-2xl border p-6">
                        {{-- Identification --}}
                        <div x-show="step === 'identification'" class="space-y-4">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.identification.title')"></h2>
                            <x-shop.field name="name" labelKey="checkout.identification.name" />
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-shop.field name="email" type="email" labelKey="checkout.identification.email" />
                                <x-shop.field name="phone" labelKey="checkout.identification.phone" />
                            </div>
                            <x-shop.field name="cpf" labelKey="checkout.identification.cpf" />
                        </div>

                        {{-- Shipping --}}
                        <div x-show="step === 'shipping'" x-cloak class="space-y-4">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.shippingStep.title')"></h2>
                            <div class="grid gap-4 sm:grid-cols-3">
                                <x-shop.field name="zip" labelKey="checkout.shippingStep.zip" />
                                <div class="sm:col-span-2"><x-shop.field name="street" labelKey="checkout.shippingStep.street" /></div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-3">
                                <x-shop.field name="number" labelKey="checkout.shippingStep.number" />
                                <div class="sm:col-span-2"><x-shop.field name="complement" labelKey="checkout.shippingStep.complement" :optional="true" /></div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-3">
                                <x-shop.field name="district" labelKey="checkout.shippingStep.district" />
                                <x-shop.field name="city" labelKey="checkout.shippingStep.city" />
                                <x-shop.field name="state" labelKey="checkout.shippingStep.state" />
                            </div>
                            <div>
                                <p class="mb-2 text-sm font-medium text-heading" x-text="$t('checkout.shippingStep.method')"></p>
                                <div class="space-y-2">
                                    <template x-for="m in ['standard', 'express']" :key="m">
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border px-4 py-3 text-sm transition"
                                            :class="form.shippingMethod === m ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed'">
                                            <input type="radio" name="shippingMethod" :checked="form.shippingMethod === m" @change="form.shippingMethod = m" class="h-4 w-4 accent-brand-500" />
                                            <span class="text-body" x-text="$t('checkout.shippingStep.' + m)"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Payment --}}
                        <div x-show="step === 'payment'" x-cloak class="space-y-4">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.payment.title')"></h2>
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="m in ['card', 'pix', 'boleto']" :key="m">
                                    <button type="button" @click="form.payment = m"
                                        class="flex flex-col items-center gap-2 rounded-lg border px-3 py-4 text-sm font-medium transition"
                                        :class="form.payment === m ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body'">
                                        <span x-html="paymentIcon(m)"></span>
                                        <span x-text="$t('checkout.payment.' + m)"></span>
                                    </button>
                                </template>
                            </div>

                            <div x-show="form.payment === 'card'" class="space-y-4 pt-2">
                                <x-shop.field name="cardNumber" labelKey="checkout.payment.cardNumber" placeholder="0000 0000 0000 0000" />
                                <x-shop.field name="cardName" labelKey="checkout.payment.cardName" />
                                <div class="grid grid-cols-2 gap-4">
                                    <x-shop.field name="cardExpiry" labelKey="checkout.payment.cardExpiry" placeholder="MM/AA" />
                                    <x-shop.field name="cardCvv" labelKey="checkout.payment.cardCvv" placeholder="123" />
                                </div>
                            </div>
                            <p x-show="form.payment === 'pix'" class="rounded-lg bg-blue-light-50 p-4 text-sm text-blue-light-700 dark:bg-blue-light-500/10" x-text="$t('checkout.payment.pixInfo')"></p>
                            <p x-show="form.payment === 'boleto'" class="rounded-lg bg-warning-50 p-4 text-sm text-warning-700 dark:bg-warning-500/10" x-text="$t('checkout.payment.boletoInfo')"></p>
                        </div>

                        {{-- Review --}}
                        <div x-show="step === 'review'" x-cloak class="space-y-5">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.review.title')"></h2>
                            <div class="rounded-lg border border-themed p-4">
                                <p class="text-sm font-medium text-heading" x-text="$t('checkout.review.deliverTo')"></p>
                                <p class="mt-1 text-sm text-muted" x-text="`${form.name} — ${form.street}, ${form.number}, ${form.district}, ${form.city}/${form.state}`"></p>
                            </div>
                            <div class="rounded-lg border border-themed p-4">
                                <p class="text-sm font-medium text-heading" x-text="$t('checkout.review.paymentMethod')"></p>
                                <p class="mt-1 text-sm text-muted" x-text="$t('checkout.payment.' + form.payment)"></p>
                            </div>
                            <div class="rounded-lg border border-themed p-4">
                                <p class="mb-2 text-sm font-medium text-heading" x-text="$t('checkout.review.items')"></p>
                                <div class="space-y-2">
                                    <template x-for="item in $store.cart.items" :key="item.id">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-body" x-text="`${item.qty}× ${item.name}`"></span>
                                            <span class="text-heading" x-text="$price(item.price * item.qty)"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Nav buttons --}}
                        <div class="mt-8 flex items-center justify-between gap-3">
                            <template x-if="stepIndex > 0">
                                <button type="button" @click="back()"
                                    class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="arrow-left" :size="16" /><span x-text="$t('common.back')"></span>
                                </button>
                            </template>
                            <template x-if="stepIndex === 0">
                                <a href="{{ route('cart') }}" class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="arrow-left" :size="16" /><span x-text="$t('cart.title')"></span>
                                </a>
                            </template>
                            <button type="submit" class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 sm:flex-none">
                                <span x-text="step === 'review' ? $t('checkout.review.placeOrder') : $t('common.continue')"></span>
                                <x-icon name="arrow-right" :size="16" />
                            </button>
                        </div>
                    </div>

                    {{-- Summary --}}
                    <div>
                        <div class="surface-card sticky top-32 rounded-2xl border p-6">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.summary')"></h2>
                            <div class="mt-4 max-h-52 space-y-3 overflow-y-auto pr-1">
                                <template x-for="item in $store.cart.items" :key="item.id">
                                    <div class="flex gap-3">
                                        <img :src="item.image" :alt="item.name" class="h-14 w-14 rounded-lg border border-themed object-cover" />
                                        <div class="flex flex-1 flex-col text-sm">
                                            <span class="line-clamp-1 text-heading" x-text="item.name"></span>
                                            <span class="text-xs text-muted" x-text="`×${item.qty}`"></span>
                                            <span class="mt-auto font-medium text-heading" x-text="$price(item.price * item.qty)"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div class="mt-5 space-y-2 border-t border-themed pt-4 text-sm">
                                <div class="flex justify-between text-body"><span x-text="$t('cart.subtotal')"></span><span x-text="$price($store.cart.subtotal)"></span></div>
                                <div x-show="$store.cart.discount > 0" class="flex justify-between text-success-600"><span x-text="$t('cart.discount')"></span><span x-text="'-' + $price($store.cart.discount)"></span></div>
                                <div class="flex justify-between text-body"><span x-text="$t('cart.shipping')"></span><span x-text="$store.cart.shipping === 0 ? $t('cart.shippingFree') : $price($store.cart.shipping)"></span></div>
                                <div class="flex justify-between border-t border-themed pt-2 text-base font-bold text-heading"><span x-text="$t('cart.total')"></span><span x-text="$price($store.cart.total)"></span></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </template>
    </div>

    @push('scripts')
    <script>
        function checkout(opts) {
            const STEPS = ['identification', 'shipping', 'payment', 'review'];
            const u = opts.user || {};
            const a = opts.address || {};
            return {
                steps: STEPS,
                stepIndex: 0,
                errors: {},
                form: {
                    name: u.name || '', email: u.email || '', phone: '', cpf: '',
                    zip: a.zip || '', street: a.street || '', number: a.number || '', complement: a.complement || '',
                    district: a.district || '', city: a.city || '', state: a.state || '',
                    shippingMethod: 'standard', payment: 'card',
                    cardNumber: '', cardName: '', cardExpiry: '', cardCvv: '',
                },
                get step() { return STEPS[this.stepIndex]; },
                paymentIcon(m) {
                    const name = m === 'card' ? 'credit-card' : (m === 'pix' ? 'zap' : 'list');
                    const paths = {
                        'credit-card': '<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
                        zap: '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
                        list: '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
                    };
                    return `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">${paths[name]}</svg>`;
                },
                validate() {
                    const t = (k) => this.$t(k);
                    const req = t('checkout.validation.required');
                    const e = {};
                    if (this.step === 'identification') {
                        if (!this.form.name) e.name = req; else if (this.form.name.length < 3) e.name = t('checkout.validation.min');
                        if (!this.form.email) e.email = req; else if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = t('checkout.validation.email');
                        if (!this.form.phone) e.phone = req;
                        if (!this.form.cpf) e.cpf = req;
                    } else if (this.step === 'shipping') {
                        ['zip', 'street', 'number', 'district', 'city', 'state'].forEach((f) => { if (!this.form[f]) e[f] = req; });
                    } else if (this.step === 'payment') {
                        if (this.form.payment === 'card') {
                            if (!this.form.cardNumber) e.cardNumber = req; else if (this.form.cardNumber.replace(/\s/g, '').length < 13) e.cardNumber = t('checkout.validation.cardNumber');
                            if (!this.form.cardName) e.cardName = req;
                            if (!this.form.cardExpiry) e.cardExpiry = req;
                            if (!this.form.cardCvv) e.cardCvv = req; else if (this.form.cardCvv.length < 3) e.cardCvv = t('checkout.validation.cvv');
                        }
                    }
                    this.errors = e;
                    return Object.keys(e).length === 0;
                },
                next() {
                    if (!this.validate()) return;
                    if (this.stepIndex < STEPS.length - 1) { this.stepIndex++; return; }
                    // place order
                    const f = this.form;
                    const address = `${f.street}, ${f.number} - ${f.district}, ${f.city}/${f.state}`;
                    this.$store.orders.placeOrder({
                        items: JSON.parse(JSON.stringify(this.$store.cart.items)),
                        subtotal: this.$store.cart.subtotal,
                        discount: this.$store.cart.discount,
                        shipping: this.$store.cart.shipping,
                        total: this.$store.cart.total,
                        payment: f.payment,
                        shippingAddress: address,
                    });
                    this.$store.cart.clear();
                    window.location.href = '{{ route('order.confirmed') }}';
                },
                back() { if (this.stepIndex > 0) { this.errors = {}; this.stepIndex--; } },
            };
        }
    </script>
    @endpush
</x-layout.store>
