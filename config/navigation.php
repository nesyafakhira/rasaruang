<?php

// Satu sumber menu sidebar. 'exact' => true: aktif hanya jika URL persis sama (untuk Dashboard).
return [
    'admin' => [
        'label' => 'Administrator',
        'items' => [
            ['label' => 'Dashboard',  'path' => '/admin',            'exact' => true],
            ['label' => 'Users',      'path' => '/admin/users'],
            ['label' => 'Categories', 'path' => '/admin/categories'],
            ['label' => 'Orders',     'path' => '/admin/orders'],
            ['label' => 'Reports',    'path' => '/admin/reports'],
            ['label' => 'Settings',   'path' => '/admin/settings'],
        ],
    ],
    'manager' => [
        'label' => 'Restaurant Manager',
        'items' => [
            ['label' => 'Dashboard',  'path' => '/manager',            'exact' => true],
            ['label' => 'Menus',      'path' => '/manager/menus'],
            ['label' => 'Categories', 'path' => '/manager/categories'],
            ['label' => 'Tables',     'path' => '/manager/tables'],
            ['label' => 'Orders',     'path' => '/manager/orders'],
            ['label' => 'Reports',    'path' => '/manager/reports'],
        ],
    ],
    'cashier' => [
        'label' => 'Kasir',
        'items' => [
            ['label' => 'Dashboard',       'path' => '/cashier',               'exact' => true],
            ['label' => 'Incoming Orders', 'path' => '/cashier/orders'],
            ['label' => 'Ready Orders',    'path' => '/cashier/ready-orders'],
            ['label' => 'Payments',        'path' => '/cashier/payments'],
            ['label' => 'Transactions',    'path' => '/cashier/transactions'],
        ],
    ],
    'kitchen' => [
        'label' => 'Kitchen Staff',
        'items' => [
            ['label' => 'Dashboard',       'path' => '/kitchen',          'exact' => true],
            ['label' => 'Kitchen Orders',  'path' => '/kitchen/orders'],
            ['label' => 'Kitchen History', 'path' => '/kitchen/history'],
        ],
    ],
];
