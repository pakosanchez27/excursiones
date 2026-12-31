@php
    $items = [
        [
            'label' => 'Inicio',
            'icon' => 'home',
            'route' => 'dashboard',
            'active' => 'dashboard',
        ],
        [
            'label' => 'Reservas',
            'icon' => 'ticket',
            'route' => 'reservations.index',
            'active' => 'reservations.*',
        ],
        [
            'label' => 'Pagos',
            'icon' => 'wallet',
            'route' => 'payments.index',
            'active' => 'payments.*',
        ],
    ];
@endphp

<nav
    aria-label="Navegación móvil"
    class="fixed inset-x-0 bottom-0 z-40
           border-t border-zinc-200 bg-white
           dark:border-zinc-800 dark:bg-zinc-900
           lg:hidden"
    style="padding-bottom: env(safe-area-inset-bottom, 0px)"
>
    <div class="grid h-16 grid-cols-4">
        @foreach ($items as $item)
            @if (Route::has($item['route']))
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    @if(request()->routeIs($item['active']))
                        aria-current="page"
                    @endif
                    @class([
                        'flex flex-col items-center justify-center gap-1',
                        'text-brand-800 dark:text-brand-300'
                            => request()->routeIs($item['active']),
                        'text-zinc-500'
                            => !request()->routeIs($item['active']),
                    ])
                >
                    <flux:icon
                        :name="$item['icon']"
                        class="size-6"
                    />

                    <span class="text-[10px] font-medium">
                        {{ $item['label'] }}
                    </span>
                </a>
            @else
                <div
                    aria-disabled="true"
                    class="flex flex-col items-center justify-center
                           gap-1 text-zinc-400"
                >
                    <flux:icon
                        :name="$item['icon']"
                        class="size-6"
                    />

                    <span class="text-[10px]">
                        {{ $item['label'] }}
                    </span>
                </div>
            @endif
        @endforeach

        <button
            type="button"
            @click="sidebarOpen = true"
            class="flex flex-col items-center justify-center
                   gap-1 text-zinc-500"
        >
            <flux:icon.bars-3 class="size-6" />

            <span class="text-[10px] font-medium">
                Más
            </span>
        </button>
    </div>
</nav>
