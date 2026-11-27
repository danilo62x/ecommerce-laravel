@props([
    'name',
    'labelKey' => null,
    'label' => null,
    'type' => 'text',
    'placeholder' => null,
    'optional' => false,
])
{{-- Bound to `form.<name>` / `errors.<name>` in the enclosing Alpine scope. --}}
<div class="space-y-1.5">
    @if ($labelKey || $label)
        <label for="f-{{ $name }}" class="block text-sm font-medium text-heading"
            @if($labelKey) x-text="$t('{{ $labelKey }}')" @endif>{{ $label }}</label>
    @endif
    <input
        id="f-{{ $name }}"
        type="{{ $type }}"
        x-model="form.{{ $name }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted disabled:opacity-50"
        :class="errors['{{ $name }}'] ? 'border-error-500' : 'border-themed'" />
    <p x-show="errors['{{ $name }}']" x-cloak class="text-xs text-error-500" x-text="errors['{{ $name }}']"></p>
</div>
