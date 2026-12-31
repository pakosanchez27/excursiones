@props([
    'title',
    'description' => null,
])

<div class="mb-6 flex flex-col gap-4
            sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight
                   text-zinc-900 dark:text-white">
            {{ $title }}
        </h1>

        @if ($description)
            <p class="mt-1 text-sm text-zinc-500
                      dark:text-zinc-400">
                {{ $description }}
            </p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
