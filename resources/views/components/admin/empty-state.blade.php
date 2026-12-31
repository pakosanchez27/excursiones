@props([
    'title',
    'description' => null,
    'icon' => 'inbox',
])

<div class="flex flex-col items-center justify-center
            rounded-xl border border-dashed border-zinc-300
            bg-white px-6 py-12 text-center
            dark:border-zinc-700 dark:bg-zinc-900">

    <div class="mb-4 rounded-2xl bg-brand-50 p-4
                text-brand-800 dark:bg-brand-950
                dark:text-brand-300">
        <flux:icon :name="$icon" class="size-8" />
    </div>

    <h3 class="text-lg font-semibold">
        {{ $title }}
    </h3>

    @if ($description)
        <p class="mt-2 max-w-md text-sm text-zinc-500">
            {{ $description }}
        </p>
    @endif

    @isset($actions)
        <div class="mt-5">
            {{ $actions }}
        </div>
    @endisset
</div>
