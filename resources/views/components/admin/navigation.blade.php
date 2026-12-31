@foreach (config('navigation', []) as $group)
    <div class="mb-5">
        <p class="mb-2 px-3 text-[10px] font-semibold
                  uppercase tracking-widest text-slate-400">
            {{ $group['label'] }}
        </p>

        <div class="space-y-1">
            @foreach ($group['items'] as $item)
                @php
                    $available = Route::has($item['route']);
                    $active = request()->routeIs($item['active']);
                @endphp

                @if ($available)
                    <a
                        href="{{ route($item['route']) }}"
                        wire:navigate
                        @if ($active) aria-current="page" @endif
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5',
                            'text-sm font-medium transition-colors',
                            'bg-white/15 text-white' => $active,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$active,
                        ])
                    >
                        <flux:icon
                            :name="$item['icon']"
                            class="size-5 shrink-0"
                        />

                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <div
                        aria-disabled="true"
                        class="flex cursor-not-allowed items-center gap-3
                               rounded-lg px-3 py-2.5 text-sm text-slate-500"
                    >
                        <flux:icon
                            :name="$item['icon']"
                            class="size-5 shrink-0"
                        />

                        <span class="flex-1">
                            {{ $item['label'] }}
                        </span>

                        <span class="text-[9px]">Próx.</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endforeach
