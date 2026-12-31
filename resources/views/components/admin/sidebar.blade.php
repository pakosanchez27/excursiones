<aside
    {{ $attributes->class([
        'flex h-full w-64 flex-col bg-brand-900 text-white',
    ]) }}
>
    <a
        href="{{ route('dashboard') }}"
        wire:navigate
        class="flex items-center gap-3 px-5 py-6"
    >
        <div class="flex size-10 items-center justify-center
                    rounded-xl bg-white/10">
            <flux:icon.map class="size-6" />
        </div>

        <div>
            <div class="text-base font-semibold">
                Excursiones
            </div>

            <div class="text-xs text-slate-400">
                Administración
            </div>
        </div>
    </a>

    <nav
        aria-label="Menú principal"
        class="flex-1 overflow-y-auto px-3 py-2"
    >
        <x-admin.navigation />
    </nav>

    <div class="border-t border-white/10 p-4">
        <div class="flex items-center gap-3">
            <div class="flex size-10 shrink-0 items-center
                        justify-center rounded-full bg-white/10">
                {{ mb_strtoupper(
                    mb_substr(auth()->user()->name, 0, 2)
                ) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-slate-400">
                    {{ auth()->user()->role->label() }}
                </p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-4">
            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-2 rounded-lg
                       px-3 py-2 text-sm text-slate-300
                       hover:bg-white/10 hover:text-white"
            >
                <flux:icon.arrow-right-start-on-rectangle
                    class="size-5"
                />

                Cerrar sesión
            </button>
        </form>
    </div>
</aside>
