@props(['price', 'priceOld' => null, 'size' => 'md', 'showBadge' => false])
@php($sizes = ['sm' => 'text-base', 'md' => 'text-lg', 'lg' => 'text-2xl'])
@php($discount = ($priceOld && $priceOld > $price) ? (int) round((($priceOld - $price) / $priceOld) * 100) : 0)
<div class="flex flex-wrap items-baseline gap-2" x-data>
    <span class="font-bold text-heading {{ $sizes[$size] ?? $sizes['md'] }}" x-text="$price({{ $price }})"></span>
    @if ($priceOld && $priceOld > $price)
        <span class="text-sm text-muted line-through" x-text="$price({{ $priceOld }})"></span>
    @endif
    @if ($showBadge && $discount > 0)
        <span class="rounded-full bg-error-50 px-2 py-0.5 text-xs font-semibold text-error-600 dark:bg-error-500/15 dark:text-error-500">-{{ $discount }}%</span>
    @endif
</div>
