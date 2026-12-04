<?php

declare(strict_types=1);

$theme = getenv('PIRANHA_THEME') ?: 'daisyui';

return [
    'theme' => $theme,

    'themes' => $theme === 'semantic' ? [] : [$theme => "piranha-grid::{$theme}"],

    'additional_themes' => [
        'custom' => dirname(__DIR__) . '/resources/views/custom-theme',
    ],
];

