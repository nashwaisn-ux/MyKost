@props(['label', 'value', 'hint' => null, 'color' => 'text-stone-900'])

<div class="bg-white p-5 border border-stone-200 shadow-sm rounded-xl">
    <p class="text-sm font-medium text-stone-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold tracking-tight {{ $color }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-stone-400">{{ $hint }}</p>
    @endif
</div>
