<?php

return [
    [
        'label' => 'General',
        'items' => [
            [
                'label' => 'Inicio',
                'icon' => 'home',
                'route' => 'dashboard',
                'active' => 'dashboard',
            ],
            [
                'label' => 'Excursiones',
                'icon' => 'map',
                'route' => 'excursions.index',
                'active' => 'excursions.*',
            ],
        ],
    ],
    [
        'label' => 'Operación',
        'items' => [
            [
                'label' => 'Reservaciones',
                'icon' => 'ticket',
                'route' => 'reservations.index',
                'active' => 'reservations.*',
            ],
            [
                'label' => 'Autobuses',
                'icon' => 'truck',
                'route' => 'buses.index',
                'active' => 'buses.*',
            ],
            [
                'label' => 'Hospedaje',
                'icon' => 'building-office',
                'route' => 'rooms.index',
                'active' => 'rooms.*',
            ],
        ],
    ],
    [
        'label' => 'Finanzas',
        'items' => [
            [
                'label' => 'Pagos de clientes',
                'icon' => 'wallet',
                'route' => 'payments.index',
                'active' => 'payments.*',
            ],
            [
                'label' => 'Proveedores',
                'icon' => 'briefcase',
                'route' => 'suppliers.index',
                'active' => 'suppliers.*',
            ],
            [
                'label' => 'Pagos administrativos',
                'icon' => 'banknotes',
                'route' => 'expenses.index',
                'active' => 'expenses.*',
            ],
        ],
    ],
    [
        'label' => 'Administración',
        'items' => [
            [
                'label' => 'Cancelaciones',
                'icon' => 'arrow-path',
                'route' => 'cancellations.index',
                'active' => 'cancellations.*',
            ],
            [
                'label' => 'Notificaciones',
                'icon' => 'bell',
                'route' => 'notifications.index',
                'active' => 'notifications.*',
            ],
        ],
    ],
];
