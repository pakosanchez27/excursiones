<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        x-on:livewire:navigated.window="sidebarOpen = false"
        class="min-h-dvh bg-zinc-50 text-zinc-900
               antialiased dark:bg-zinc-950 dark:text-zinc-100"
    >
        {{-- Menú lateral de escritorio --}}
        <x-admin.sidebar
            class="fixed inset-y-0 left-0 z-40 hidden lg:flex"
        />

        {{-- Fondo del menú móvil --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-50 bg-black/50 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Menú lateral móvil --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition:enter="transition duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-[60] lg:hidden"
            role="dialog"
            aria-label="Menú de navegación"
        >
            <div class="absolute right-2 top-2 z-10">
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Cerrar menú"
                    class="rounded-lg p-2 text-white
                           hover:bg-white/10"
                >
                    <flux:icon.x-mark class="size-5" />
                </button>
            </div>

            <x-admin.sidebar />
        </div>

        {{-- Área administrativa --}}
        <div class="min-h-dvh lg:pl-64">

            <x-admin.topbar />

            <main
                class="mx-auto w-full max-w-[1600px]
                       px-4 pt-6 lg:px-8 lg:pt-8"
                style="padding-bottom: calc(
                    5.5rem + env(safe-area-inset-bottom, 0px)
                )"
            >
                {{ $slot }}
            </main>

            <x-admin.mobile-nav />

        </div>

        @fluxScripts
    </body>
</html>
