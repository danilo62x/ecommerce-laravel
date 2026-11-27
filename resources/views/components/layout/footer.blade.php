@php($supportLinks = ['footer.help', 'footer.shipping', 'footer.returns', 'footer.faq'])
@php($companyLinks = ['common.about', 'footer.careers', 'footer.press', 'footer.privacy', 'footer.terms'])
@php($social = ['globe', 'mail', 'users', 'star'])
@php($payments = ['credit-card', 'dollar', 'gift', 'shield-check'])
<footer class="border-t border-themed bg-white dark:bg-gray-dark"
    x-data="{ email: '', subscribe() { if (!this.email.trim()) return; $store.ui.notifySuccess($t('home.newsletterSuccess')); this.email = ''; } }">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-5">
            <div class="col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-lg font-bold text-white shadow-theme-md">L</span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </div>
                <p class="mt-4 max-w-xs text-sm text-muted" x-text="$t('footer.tagline')"></p>
                <div class="mt-5 flex gap-2">
                    @foreach ($social as $icon)
                        <a href="#" aria-label="{{ $icon }}"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-themed text-muted transition hover:bg-gray-50 hover:text-brand-600 dark:hover:bg-gray-800">
                            <x-icon :name="$icon" :size="18" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-heading" x-text="$t('footer.shop')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach (array_slice($categories, 0, 5) as $c)
                        <li>
                            <a href="{{ route('category', $c['slug']) }}" class="text-sm text-muted transition hover:text-brand-600"
                                x-text="$t('categories.{{ $c['slug'] }}.name')"></a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-heading" x-text="$t('footer.support')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($supportLinks as $key)
                        <li><a href="#" class="text-sm text-muted transition hover:text-brand-600" x-text="$t('{{ $key }}')"></a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-heading" x-text="$t('footer.company')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($companyLinks as $key)
                        <li>
                            @if ($key === 'common.about')
                                <a href="{{ route('about') }}" class="text-sm text-muted transition hover:text-brand-600" x-text="$t('{{ $key }}')"></a>
                            @else
                                <a href="#" class="text-sm text-muted transition hover:text-brand-600" x-text="$t('{{ $key }}')"></a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- newsletter --}}
        <div class="mt-12 grid gap-4 rounded-2xl border border-themed bg-gray-50 p-6 dark:bg-gray-900/40 md:grid-cols-2 md:items-center">
            <div>
                <h3 class="text-base font-semibold text-heading" x-text="$t('footer.newsletterTitle')"></h3>
                <p class="mt-1 text-sm text-muted" x-text="$t('footer.newsletterDesc')"></p>
            </div>
            <form @submit.prevent="subscribe()" class="flex gap-2">
                <input type="email" x-model="email" :placeholder="$t('home.newsletterPlaceholder')"
                    class="h-11 flex-1 rounded-lg border border-themed bg-white px-4 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('home.newsletterCta')"></button>
            </form>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-sm text-muted" x-text="$t('footer.rights')"></p>
            <div class="flex items-center gap-2">
                <span class="text-xs text-muted"><span x-text="$t('footer.payments')"></span>:</span>
                @foreach ($payments as $icon)
                    <span class="flex h-8 w-10 items-center justify-center rounded-md border border-themed text-muted">
                        <x-icon :name="$icon" :size="16" />
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</footer>
