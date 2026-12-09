<?php

declare(strict_types=1);

$theme = getenv('PIRANHA_THEME') ?: 'daisyui';

$toasts =
    class_exists(\Piranha\Toast\ToastRack::class)
    && filter_var(getenv('PIRANHA_TOASTS') ?: 'true', FILTER_VALIDATE_BOOLEAN);

return [
    'theme' => $theme,

    'toast_errors' => $toasts,
    'toast_hides_errors' => $toasts,

    'themes' => $theme === 'semantic' ? [] : [$theme => "piranha-grid::{$theme}"],

    'additional_themes' => [
        'custom' => dirname(__DIR__) . '/resources/views/custom-theme',
    ],
];

