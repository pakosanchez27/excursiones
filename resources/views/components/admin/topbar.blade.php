<header
    class="sticky top-0 z-30 flex h-16 items-center gap-3
           border-b border-zinc-200 bg-white px-4
           dark:border-zinc-800 dark:bg-zinc-900 lg:px-8"
>
    <button
        type="button"
        @click="sidebarOpen = true"
        aria-label="Abrir menú"
        class="rounded-lg p-2 hover:bg-zinc-100
               dark:hover:bg-zinc-800 lg:hidden"
    >
        <flux:icon.bars-3 class="size-6" />
    </button>

    <div class="min-w-0 flex-1">
        <p class="text-[10px] font-medium uppercase
                  tracking-wider text-zinc-500">
            Excursión activa
        </p>

        <div class="flex items-center gap-2">
            @if (Route::has('excursions.index'))
                <a
                    href="{{ route('excursions.index') }}"
                    wire:navigate
                    class="truncate text-sm font-semibold"
                >
                    Seleccionar excursión
                </a>
            @else
                <span class="truncate text-sm font-semibold">
                    Sin excursión seleccionada
                </span>
            @endif

            <flux:icon.chevron-down
                class="size-4 text-zinc-400"
            />
        </div>
    </div>

    @if (Route::has('notifications.index'))
        <a
            href="{{ route('notifications.index') }}"
            wire:navigate
            aria-label="Notificaciones"
            class="rounded-lg p-2 hover:bg-zinc-100
                   dark:hover:bg-zinc-800"
        >
            <flux:icon.bell class="size-6" />
        </a>
    @else
        <button
            type="button"
            disabled
            aria-label="Notificaciones no disponibles"
            class="cursor-not-allowed p-2 text-zinc-400"
        >
            <flux:icon.bell class="size-6" />
        </button>
    @endif

    <flux:dropdown position="bottom" align="end">
        <flux:button variant="ghost"
                     aria-label="Cambiar apariencia">
            <flux:icon.sun class="size-5" />
        </flux:button>

        <flux:menu>
            <flux:menu.item
                icon="sun"
                x-on:click="$flux.appearance = 'light'"
            >
                Claro
            </flux:menu.item>

            <flux:menu.item
                icon="moon"
                x-on:click="$flux.appearance = 'dark'"
            >
                Oscuro
            </flux:menu.item>

            <flux:menu.item
                icon="computer-desktop"
                x-on:click="$flux.appearance = 'system'"
            >
                Sistema
            </flux:menu.item>
        </flux:menu>
    </flux:dropdown>

    <flux:dropdown position="bottom" align="end">
        <flux:button variant="ghost"
                     aria-label="Menú de usuario">
            <span class="flex size-8 items-center
                         justify-center rounded-full
                         bg-brand-100 text-xs font-semibold
                         text-brand-900">
                {{ mb_strtoupper(
                    mb_substr(auth()->user()->name, 0, 2)
                ) }}
            </span>
        </flux:button>

        <flux:menu>
            <div class="px-3 py-2">
                <p class="text-sm font-semibold">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-zinc-500">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <flux:menu.separator />

            @if (Route::has('profile.edit'))
                <flux:menu.item
                    :href="route('profile.edit')"
                    icon="cog-6-tooth"
                    wire:navigate
                >
                    Mi perfil
                </flux:menu.item>
            @elseif (Route::has('settings.profile'))
                <flux:menu.item
                    :href="route('settings.profile')"
                    icon="cog-6-tooth"
                    wire:navigate
                >
                    Mi perfil
                </flux:menu.item>
            @endif

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <flux:menu.item
                    as="button"
                    type="submit"
                    icon="arrow-right-start-on-rectangle"
                >
                    Cerrar sesión
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
</header>
