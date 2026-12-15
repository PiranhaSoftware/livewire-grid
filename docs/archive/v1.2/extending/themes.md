---
title: Custom Themes
description:
  Create your own PiranhaGrid theme, or a partial theme that overrides a few
  views.
---

# Custom Themes

Themes are pretty simple in PiranhaGrid. A theme is just a directory of Blade
views, so if you're comfortable with Blade, you can make your own theme.

Read [Configuring Themes](../themes/configure.md) first. It describes the view
data, helpers, and theme classes that your views will use.

## Creating a Theme

The quickest way to start is to publish the views, then copy the theme you want
to build on:

```shell
php artisan vendor:publish --tag=piranha-grid-views
```

Your custom theme needs only to contain the views you want to change:

```text
resources/views/piranha-grid/my-theme/
├── table/
│   └── tbody.blade.php
└── toolbar.blade.php
```

See [Theme Stack](../themes/configure.md#theme-stack) for how views fall through
the stack.

## Registering a Theme

Register the theme in `config/piranha-grid.php`, with a name and the path to its
views:

```php
'themes' => [
    'my-theme' => resource_path('views/piranha-grid/my-theme'),
    'daisyui' => 'piranha-grid::daisyui',
    'tailwind' => 'piranha-grid::tailwind',
],
```

The first theme is the default, and falls through to the themes after it. Here,
`my-theme` falls through to `daisyui`, then `tailwind`, then `semantic`.

To make your theme available for `useTheme()` without it being part of the
stack, add it to `additional_themes`:

```php
'additional_themes' => [
    'my-theme' => resource_path('views/piranha-grid/my-theme'),
],
```

An additional theme is placed on top of the theme stack.

### Registering in Code

A package can register a theme from its service provider:

```php
use Piranha\Grid\Models\Theme;

Theme::addTheme('my-theme', __DIR__ . '/../resources/views/theme');
```

An additional theme is registered with the `additional` argument:

```php
Theme::addTheme('my-theme', $path, additional: true);
```

Themes added in code are stacked in the order they are added, and the last theme
added is the default. You can override this with `Theme::setDefaultTheme()`.

## Writing Views

The following conventions are recommended:

### Theme Classes

Give every element a `pg-` class, and a
[theme class key](../themes/configure.md#theme-class-keys) with your defaults as
the second argument. This is what lets users add to or replace your classes:

```blade
<div @class([
    "pg-toolbar",
    $renderThemeClass("toolbar", "mb-4 flex items-center"),
])>
```

You should try to follow the theme class keys used by other themes for
consistency.

### Rendering Other Views

To ensure rendered views fall through the theme stack, use `$renderTheme()`:

```blade
{!! $renderTheme("table.tbody") !!}
```

### Features

Wrap anything that belongs to an optional feature with `$hasConcern()`:

```blade
@if ($hasConcern("sorting") && $column->sortable)
  {!! $renderTheme("concerns.sorting.label", compact("column")) !!}
@endif
```
