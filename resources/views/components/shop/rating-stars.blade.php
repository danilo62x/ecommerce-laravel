@props(['rating' => 0, 'size' => 16, 'showValue' => false, 'count' => null])
@php($pct = max(0, min(100, ($rating / 5) * 100)))
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }}>
    <span class="relative inline-block" style="width: {{ $size * 5 }}px; height: {{ $size }}px" aria-hidden>
        <span class="absolute inset-0 flex text-gray-300 dark:text-gray-600">
            @for ($i = 0; $i < 5; $i++)
                <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
            @endfor
        </span>
        <span class="absolute inset-0 flex overflow-hidden text-warning-400" style="width: {{ $pct }}%">
            @for ($i = 0; $i < 5; $i++)
                <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
            @endfor
        </span>
    </span>
    @if ($showValue)
        <span class="text-sm font-medium text-heading">{{ number_format($rating, 1) }}</span>
    @endif
    @if (!is_null($count))
        <span class="text-sm text-muted">({{ $count }})</span>
    @endif
</span>
