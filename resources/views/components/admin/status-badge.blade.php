@props(['status'])

@php
    $status = $status instanceof \BackedEnum
        ? $status->value
        : $status;

    [$label, $color] = match ($status) {
        'available' => ['Disponible', 'green'],
        'reserved' => ['Apartado', 'amber'],
        'confirmed' => ['Confirmado', 'purple'],
        'paid' => ['Liquidado', 'blue'],
        'pending' => ['Pendiente', 'amber'],
        'validated' => ['Validado', 'green'],
        'cancelled' => ['Cancelado', 'red'],
        'expired' => ['Vencido', 'red'],
        'blocked' => ['Bloqueado', 'zinc'],
        'active' => ['Activo', 'green'],
        'inactive' => ['Inactivo', 'zinc'],
        'draft' => ['Borrador', 'zinc'],
        'selling' => ['En venta', 'blue'],
        'ongoing' => ['En curso', 'purple'],
        'completed' => ['Concluido', 'green'],
        default => ['Sin clasificar', 'zinc'],
    };
@endphp

<flux:badge :color="$color" size="sm">
    {{ $label }}
</flux:badge>
