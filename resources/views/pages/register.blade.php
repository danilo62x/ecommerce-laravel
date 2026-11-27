<x-layout.blank :pageTitle="'Criar conta'">
    <div class="relative flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-50 via-white to-brand-100 px-4 py-10 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"
        x-data="{ loading: false, password: '', confirm: '', clientError: '', onSubmit(e) {
            this.clientError = '';
            if (this.password !== this.confirm) { e.preventDefault(); this.clientError = $t('auth.passwordMismatch'); return; }
            this.loading = true;
        } }">
        <div class="w-full max-w-md">
            <div class="mb-6 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md">
                    <span class="text-2xl font-bold">L</span>
                </a>
                <h1 class="mt-5 text-title-sm font-bold text-heading" x-text="$t('auth.registerTitle')"></h1>
                <p class="mt-2 text-sm text-muted" x-text="$t('auth.registerSubtitle')"></p>
            </div>

            <div class="surface-card rounded-2xl border p-6 shadow-theme-md md:p-8">
                <form method="post" action="{{ route('register.submit') }}" @submit="onSubmit($event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.name')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="user" :size="18" /></span>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                            <input type="email" name="email" required value="{{ old('email') }}"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                            <input type="password" name="password" x-model="password" required
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.confirmPassword')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                            <input type="password" name="password_confirmation" x-model="confirm" required
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>

                    <button type="submit" :disabled="loading"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring disabled:opacity-60">
                        <template x-if="loading">
                            <span class="flex items-center gap-2"><span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span><span x-text="$t('auth.registering')"></span></span>
                        </template>
                        <template x-if="!loading"><span x-text="$t('auth.registerCta')"></span></template>
                    </button>

                    <p x-show="clientError" x-cloak class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500" x-text="clientError"></p>
                    @if ($errors->any())
                        <p class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">{{ $errors->first() }}</p>
                    @endif
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-muted">
                <span x-text="$t('auth.hasAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginCta')"></a>
            </p>
        </div>
    </div>
</x-layout.blank>
