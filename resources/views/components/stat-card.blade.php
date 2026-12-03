@props(['label', 'value', 'hint' => null, 'color' => 'text-gray-900'])

<div class="bg-white p-5 shadow sm:rounded-lg">
    <p class="text-sm text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-3xl font-semibold {{ $color }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>
    @endif
</div>