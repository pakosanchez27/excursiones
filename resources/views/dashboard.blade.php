<x-layouts::app :title="__('Inicio')">

    <x-admin.page-header
        title="Panel administrativo"
        :description="'Bienvenido, '.auth()->user()->name"
    >
        @if (Route::has('reservations.create'))
            <x-slot:actions>
                <flux:button
                    :href="route('reservations.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Nueva reservación
                </flux:button>
            </x-slot:actions>
        @endif
    </x-admin.page-header>

    {{-- Indicadores principales --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

        <x-admin.stat-card
            label="Asientos disponibles"
            value="—"
            icon="truck"
            color="success"
        />

        <x-admin.stat-card
            label="Reservaciones"
            value="—"
            icon="ticket"
            color="warning"
        />

        <x-admin.stat-card
            label="Ingresos"
            value="—"
            icon="wallet"
            color="info"
        />

        <x-admin.stat-card
            label="Saldo por cobrar"
            value="—"
            icon="banknotes"
        />

    </div>

    {{-- Excursión activa --}}
    <section class="mt-6">
        <div class="rounded-2xl bg-brand-900
                    p-6 text-white sm:p-8">

            <p class="text-sm text-brand-200">
                Gestión de excursiones
            </p>

            <h2 class="mt-2 text-2xl font-bold">
                Organiza tu próximo viaje
            </h2>

            <p class="mt-2 max-w-xl text-sm text-brand-200">
                Controla reservaciones, habitaciones,
                autobuses, pagos y proveedores desde
                una sola aplicación.
            </p>

            <div class="mt-5">
                @if (Route::has('excursions.index'))
                    <flux:button
                        :href="route('excursions.index')"
                        wire:navigate
                    >
                        Mis excursiones
                    </flux:button>
                @endif
            </div>
        </div>
    </section>

    {{-- Acciones rápidas --}}
    <section class="mt-8">

        <h2 class="mb-4 text-lg font-semibold">
            Acciones rápidas
        </h2>

        @php
            $actions = [
                [
                    'label' => 'Nueva reserva',
                    'icon' => 'ticket',
                    'route' => 'reservations.create',
                ],
                [
                    'label' => 'Registrar abono',
                    'icon' => 'wallet',
                    'route' => 'payments.create',
                ],
                [
                    'label' => 'Autobuses',
                    'icon' => 'truck',
                    'route' => 'buses.index',
                ],
                [
                    'label' => 'Hospedaje',
                    'icon' => 'building-office',
                    'route' => 'rooms.index',
                ],
                [
                    'label' => 'Proveedores',
                    'icon' => 'briefcase',
                    'route' => 'suppliers.index',
                ],
                [
                    'label' => 'Egresos',
                    'icon' => 'banknotes',
                    'route' => 'expenses.index',
                ],
            ];
        @endphp

        <div class="grid grid-cols-3 gap-3 lg:grid-cols-6">

            @foreach ($actions as $action)

                @if (Route::has($action['route']))

                    <a
                        href="{{ route($action['route']) }}"
                        wire:navigate
                        class="flex min-h-28 flex-col items-center
                               justify-center gap-3 rounded-xl
                               border border-zinc-200 bg-white p-3
                               text-center transition
                               hover:border-brand-400
                               dark:border-zinc-800
                               dark:bg-zinc-900"
                    >
                        <flux:icon
                            :name="$action['icon']"
                            class="size-7 text-brand-800
                                   dark:text-brand-300"
                        />

                        <span class="text-xs font-medium">
                            {{ $action['label'] }}
                        </span>
                    </a>

                @else

                    <div
                        aria-disabled="true"
                        class="flex min-h-28 flex-col items-center
                               justify-center gap-2 rounded-xl
                               border border-zinc-200 bg-white p-3
                               text-center opacity-50
                               dark:border-zinc-800
                               dark:bg-zinc-900"
                    >
                        <flux:icon
                            :name="$action['icon']"
                            class="size-7"
                        />

                        <span class="text-xs font-medium">
                            {{ $action['label'] }}
                        </span>

                        <span class="text-[10px] text-zinc-500">
                            Próximamente
                        </span>
                    </div>

                @endif

            @endforeach

        </div>

    </section>

    {{-- Estado inicial --}}
    <section class="mt-8">

        <x-admin.empty-state
            title="Todavía no hay una excursión activa"
            description="Los indicadores estarán disponibles
                         cuando registres y selecciones
                         tu primera excursión."
            icon="map"
        >
            @if (Route::has('excursions.create'))
                <x-slot:actions>
                    <flux:button
                        :href="route('excursions.create')"
                        variant="primary"
                        icon="plus"
                        wire:navigate
                    >
                        Crear excursión
                    </flux:button>
                </x-slot:actions>
            @endif
        </x-admin.empty-state>

    </section>

</x-layouts::app>
