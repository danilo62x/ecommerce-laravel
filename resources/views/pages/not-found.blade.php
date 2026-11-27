<x-layout.store :pageTitle="'404'">
    <div class="flex min-h-[60vh] flex-col items-center justify-center px-4 text-center">
        <p class="text-title-xl font-bold text-brand-500 sm:text-title-2xl">404</p>
        <h1 class="mt-2 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('notFound.title')"></h1>
        <p class="mx-auto mt-3 max-w-md text-sm text-muted" x-text="$t('notFound.subtitle')"></p>
        <a href="{{ route('home') }}" class="mt-8 flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="home" :size="18" />
            <span x-text="$t('notFound.cta')"></span>
        </a>
    </div>
</x-layout.store>
