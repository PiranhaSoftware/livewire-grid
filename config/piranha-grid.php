<?php

declare(strict_types=1);

return [
    /*
     |--------------------------------------------------------------------------
     | Register Columns
     |--------------------------------------------------------------------------
     |
     | A number of PiranhaGrid columns are available out of the box. You can
     | add your own columns here, or override the default columns. Just specify
     | the column type and the view that should be used to render it.
     |
     */

    'columns' => [
        'text' => 'piranha-grid.theme::columns.text',
        'link' => 'piranha-grid.theme::columns.link',
        'email' => 'piranha-grid.theme::columns.email',
        'tags' => 'piranha-grid.theme::columns.tags',
        'view' => 'piranha-grid.theme::columns.view',
        'actions' => 'piranha-grid.theme::columns.actions',
        'datetime' => 'piranha-grid.theme::columns.datetime',
        'datetime.date' => 'piranha-grid.theme::columns.datetime.date',
        'datetime.day-date' => 'piranha-grid.theme::columns.datetime.day-date',
        'datetime.diff' => 'piranha-grid.theme::columns.datetime.diff',
    ],

    /*
     |--------------------------------------------------------------------------
     | Register Column Labels
     |--------------------------------------------------------------------------
     |
     | Should you need custom column label types, you can add them here. Just
     | specify the label type and the view that should be used to render it.
     |
     */

    'labels' => [
        'text' => 'piranha-grid.theme::labels.text',
    ],

    /*
     |--------------------------------------------------------------------------
     | Register Column Filters
     |--------------------------------------------------------------------------
     |
     | The included filters should cover most uses, but if you need something
     | custom, you can add it here. Just specify the filter type and the class
     | that implements it.
     |
     | A filter type must implement Piranha\Grid\Filters\Contracts\Filterable,
     | Piranha\Grid\Filters\Contracts\MatchesValue for in-memory filtering, and
     | Piranha\Grid\Filters\Contracts\BuildsQuery for Eloquent filtering.
     |
     */

    'filters' => [
        'text' => \Piranha\Grid\Filters\TextFilter::class,
        'number' => \Piranha\Grid\Filters\NumberFilter::class,
        'boolean' => \Piranha\Grid\Filters\BooleanFilter::class,
        'select' => \Piranha\Grid\Filters\SelectFilter::class,
        'multiselect' => \Piranha\Grid\Filters\MultiSelectFilter::class,
        'date' => \Piranha\Grid\Filters\DateFilter::class,
        'time' => \Piranha\Grid\Filters\TimeFilter::class,
    ],

    /*
     |--------------------------------------------------------------------------
     | PiranhaGrid Themes
     |--------------------------------------------------------------------------
     |
     | By default the first listed theme will be used to render your grids.
     |
     | Themes are stacked allowing you to create partial overrides that fall
     | through to the next theme in the stack. The base theme is 'semantic'
     | which is a simple semantic HTML theme.
     |
     | Bundled themes:
     | * semantic - an unstyled semantic HTML theme
     | * tailwind - a Tailwind CSS 4 theme using a custom palette
     | * daisyui - a DaisyUI 5 (Tailwind CSS 4) theme
     | * flux - a Flux 2 (Tailwind CSS 4) theme
     | * flowbite - a Flowbite 4 (Tailwind CSS 4) theme
     | * bootstrap - a Bootstrap 6 theme
     |
     */

    'themes' => [
        //'my-theme' => resource_path('views/piranha-grid/my-theme'),
        'daisyui' => 'piranha-grid::daisyui',
        'tailwind' => 'piranha-grid::tailwind',
        // semantic is automatically registered
    ],

    // themes that are not in the main stack, but can be applied directly to a
    // grid with useTheme()
    'additional_themes' => [
        // 'my-theme' => resource_path('views/piranha-grid/my-theme'),
    ],

    /*
     |--------------------------------------------------------------------------
     | Toast Validation Errors
     |--------------------------------------------------------------------------
     |
     | When piranha-software/laravel-toast is installed, grid validation errors
     | (e.g. invalid filter values) are shown as toasts. Set to false to turn
     | this off. Has no effect if the package is not installed.
     |
     */

    'toast_errors' => true,

    // hide the inline error messages when toasts are enabled
    'toast_hides_errors' => false,
];

