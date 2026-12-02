<?php

return [
    'theme' => 'light', // light, dark, auto
    'position' => 'top-right',
    'duration' => 4500,
    'max_toasts' => 5,
    'newest_on_top' => true,
    'close_button' => true,
    'progress_bar' => true,
    'pause_on_hover' => true,
    'dismissible' => true,
    'rtl' => false,
    'gap' => 12,
    'offset' => 24,
    'z_index' => 99999,
    'animations' => true,
    'icons' => true,
    'types' => [
        'success' => ['accent' => '#16a34a', 'icon' => '✓'],
        'info' => ['accent' => '#2563eb', 'icon' => 'i'],
        'warning' => ['accent' => '#d97706', 'icon' => '!'],
        'error' => ['accent' => '#dc2626', 'icon' => '×'],
        'loading' => ['accent' => '#6366f1', 'icon' => '…'],
    ],
];