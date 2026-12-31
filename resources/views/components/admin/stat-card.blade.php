@props([
    'label',
    'value',
    'icon' => 'chart-bar',
    'description' => null,
    'color' => 'default',
])

@php
    $colors = match ($color) {
        'success' => 'bg-green-50 text-green-600
                      dark:bg-green-950 dark:text-green-400',

        'warning' => 'bg-amber-50 text-amber-600
                      dark:bg-amber-950 dark:text-amber-400',

        'danger' => 'bg-red-50 text-red-600
                     dark:bg-red-950 dark:text-red-400',

        'info' => 'bg-blue-50 text-blue-600
                   dark:bg-blue-950 dark:text-blue-400',

        default => 'bg-brand-50 text-brand-800
                    dark:bg-brand-950 dark:text-brand-300',
    };
@endphp

<div {{ $attributes->class([
    'rounded-xl border border-zinc-200 bg-white p-4',
    'dark:border-zinc-800 dark:bg-zinc-900',
]) }}>
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <p class="text-xs font-medium text-zinc-500
                      dark:text-zinc-400 sm:text-sm">
                {{ $label }}
            </p>

            <p class="mt-2 text-xl font-bold tracking-tight
                      sm:text-2xl">
                {{ $value }}
            </p>
        </div>

        <div class="shrink-0 rounded-xl p-2.5 {{ $colors }}">
            <flux:icon :name="$icon" class="size-5" />
        </div>
    </div>

    @if ($description)
        <p class="mt-3 text-xs text-zinc-500">
            {{ $description }}
        </p>
    @endif
</div>
