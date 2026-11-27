<x-layout.store :pageTitle="$pageTitle">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="{
            form: { name: '', email: '', subject: '', message: '' },
            errors: {},
            submitting: false,
            validate() {
                const req = $t('checkout.validation.required');
                const e = {};
                if (!this.form.name) e.name = req;
                if (!this.form.email) e.email = req; else if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = $t('checkout.validation.email');
                if (!this.form.subject) e.subject = req;
                if (!this.form.message) e.message = req; else if (this.form.message.length < 10) e.message = $t('checkout.validation.min');
                this.errors = e;
                return Object.keys(e).length === 0;
            },
            submit() {
                if (!this.validate()) return;
                this.submitting = true;
                setTimeout(() => {
                    this.submitting = false;
                    $store.ui.notifySuccess($t('contact.success'));
                    this.form = { name: '', email: '', subject: '', message: '' };
                    this.errors = {};
                }, 600);
            },
        }">
        <x-shop.breadcrumb :items="[
            ['labelKey' => 'breadcrumb.home', 'to' => route('home')],
            ['labelKey' => 'common.contact'],
        ]" />

        <div class="mt-8 text-center">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_320px]">
            <div class="surface-card rounded-2xl border p-6 sm:p-8">
                <form @submit.prevent="submit()" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-shop.field name="name" labelKey="contact.name" />
                        <x-shop.field name="email" type="email" labelKey="contact.email" />
                    </div>
                    <x-shop.field name="subject" labelKey="contact.subject" />
                    <div class="space-y-1.5">
                        <label for="f-message" class="block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                        <textarea id="f-message" rows="5" x-model="form.message"
                            class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                            :class="errors['message'] ? 'border-error-500' : 'border-themed'"></textarea>
                        <p x-show="errors['message']" x-cloak class="text-xs text-error-500" x-text="errors['message']"></p>
                    </div>
                    <button type="submit" :disabled="submitting"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                        <x-icon name="mail" :size="16" />
                        <span x-text="submitting ? $t('contact.sending') : $t('contact.send')"></span>
                    </button>
                </form>
            </div>

            <div class="space-y-4">
                <div class="surface-card rounded-2xl border p-6">
                    <h2 class="font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                    <div class="mt-4 space-y-4">
                        @foreach ([
                            ['icon' => 'mail', 'label' => 'contact.email', 'value' => 'contato@loja.com', 'i18nVal' => false],
                            ['icon' => 'phone', 'label' => 'contact.phone', 'value' => '+55 11 4000-0000', 'i18nVal' => false],
                            ['icon' => 'map-pin', 'label' => 'contact.address', 'value' => 'contact.addressValue', 'i18nVal' => true],
                            ['icon' => 'clock', 'label' => 'contact.hours', 'value' => 'contact.hoursValue', 'i18nVal' => true],
                        ] as $item)
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon :name="$item['icon']" :size="18" /></span>
                                <div>
                                    <p class="text-xs text-muted" x-text="$t('{{ $item['label'] }}')"></p>
                                    @if ($item['i18nVal'])
                                        <p class="text-sm font-medium text-heading" x-text="$t('{{ $item['value'] }}')"></p>
                                    @else
                                        <p class="text-sm font-medium text-heading">{{ $item['value'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.store>
