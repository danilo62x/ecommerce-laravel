<x-layout.store :pageTitle="$pageTitle">
    <x-shop.account-layout active="addresses">
        <div class="space-y-5" x-data="{
            showForm: false,
            editingId: null,
            form: { label: '', recipient: '', street: '', number: '', complement: '', district: '', city: '', state: '', zip: '' },
            errors: {},
            get addresses() { return $store.auth.user ? $store.auth.user.addresses : []; },
            startAdd() { this.editingId = null; this.form = { label: '', recipient: '', street: '', number: '', complement: '', district: '', city: '', state: '', zip: '' }; this.errors = {}; this.showForm = true; },
            startEdit(a) { this.editingId = a.id; this.form = { label: a.label, recipient: a.recipient, street: a.street, number: a.number, complement: a.complement || '', district: a.district, city: a.city, state: a.state, zip: a.zip }; this.errors = {}; this.showForm = true; },
            validate() {
                const req = $t('checkout.validation.required');
                const e = {};
                ['label', 'recipient', 'street', 'number', 'district', 'city', 'state', 'zip'].forEach((f) => { if (!this.form[f]) e[f] = req; });
                this.errors = e;
                return Object.keys(e).length === 0;
            },
            save() {
                if (!this.validate()) return;
                if (this.editingId) $store.auth.updateAddress(this.editingId, { ...this.form });
                else $store.auth.addAddress({ ...this.form });
                $store.ui.notify($t('account.addressSaved'), 'success');
                this.showForm = false; this.editingId = null;
            },
            remove(id) { $store.auth.removeAddress(id); $store.ui.notify($t('account.addressRemoved'), 'info'); },
        }">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('account.addressBook')"></h2>
                <button type="button" x-show="!showForm" @click="startAdd()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('account.addAddress')"></span>
                </button>
            </div>

            <div x-show="showForm" x-cloak class="surface-card rounded-2xl border p-6">
                <h3 class="mb-4 font-semibold text-heading" x-text="editingId ? $t('account.editAddress') : $t('account.addAddress')"></h3>
                <form @submit.prevent="save()" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-shop.field name="label" labelKey="account.addresses" placeholder="Casa / Trabalho" />
                        <x-shop.field name="recipient" labelKey="checkout.identification.name" />
                    </div>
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
                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="h-11 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                        <button type="button" @click="showForm = false; editingId = null"
                            class="h-11 rounded-lg border border-themed px-6 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    </div>
                </form>
            </div>

            <template x-if="addresses.length === 0 && !showForm">
                <div class="surface-card rounded-2xl border">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="map-pin" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('account.noAddresses')"></h3>
                        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('account.noAddressesDesc')"></p>
                    </div>
                </div>
            </template>

            <div x-show="addresses.length > 0" class="grid gap-4 sm:grid-cols-2">
                <template x-for="a in addresses" :key="a.id">
                    <div class="surface-card rounded-2xl border p-5">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-heading" x-text="a.label"></span>
                                <span x-show="a.isDefault" class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15" x-text="$t('account.defaultAddress')"></span>
                            </div>
                            <div class="flex gap-1">
                                <button type="button" @click="startEdit(a)" :aria-label="$t('common.edit')" class="text-gray-400 hover:text-brand-600"><x-icon name="edit" :size="16" /></button>
                                <button type="button" @click="remove(a.id)" :aria-label="$t('common.delete')" class="text-gray-400 hover:text-error-500"><x-icon name="trash" :size="16" /></button>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-body" x-text="a.recipient"></p>
                        <p class="text-sm text-muted" x-text="`${a.street}, ${a.number}${a.complement ? ' — ' + a.complement : ''}`"></p>
                        <p class="text-sm text-muted" x-text="`${a.district}, ${a.city}/${a.state} · ${a.zip}`"></p>
                    </div>
                </template>
            </div>
        </div>
    </x-shop.account-layout>
</x-layout.store>
