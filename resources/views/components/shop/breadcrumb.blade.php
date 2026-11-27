@props(['items' => []])
{{-- $items: list of ['label' => string|null, 'labelKey' => i18n key|null, 'to' => url|null] --}}
<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
        @foreach ($items as $i => $item)
            @php($last = $i === count($items) - 1)
            <li class="flex items-center gap-1.5">
                @if (!empty($item['to']) && !$last)
                    <a href="{{ $item['to'] }}" class="text-muted transition hover:text-brand-600 dark:hover:text-brand-400"
                        @isset($item['labelKey']) x-text="$t('{{ $item['labelKey'] }}')" @endisset>{{ $item['label'] ?? '' }}</a>
                @else
                    <span @if($last) aria-current="page" @endif class="{{ $last ? 'font-medium text-heading' : 'text-muted' }}"
                        @isset($item['labelKey']) x-text="$t('{{ $item['labelKey'] }}')" @endisset>{{ $item['label'] ?? '' }}</span>
                @endif
                @unless ($last)
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
