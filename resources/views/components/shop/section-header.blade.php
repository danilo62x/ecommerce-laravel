@props(['titleKey' => null, 'title' => '', 'linkTo' => null, 'linkLabelKey' => null])
<div class="mb-6 flex items-end justify-between">
    <h2 class="text-xl font-bold text-heading sm:text-2xl" @isset($titleKey) x-text="$t('{{ $titleKey }}')" @endisset>{{ $title }}</h2>
    @if ($linkTo && $linkLabelKey)
        <a href="{{ $linkTo }}" class="text-sm font-medium text-brand-600 transition hover:text-brand-700">
            <span x-text="$t('{{ $linkLabelKey }}')"></span> →
        </a>
    @endif
</div>
