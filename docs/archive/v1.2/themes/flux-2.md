---
title: Flux 2 Theme
description: A Flux 2 (Tailwind CSS 4) theme for PiranhaGrid.
---

# Flux 2

The `flux` theme renders the grid with [Flux](https://fluxui.dev) components, so
it matches the rest of a Flux application, including dark mode.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`flux` theme needs:

- Tailwind CSS 4
- Flux 2 (free)

## Setup

Add the theme to your stack in `config/piranha-grid.php`:

```php
return [
    //...

    'themes' => [
        'flux' => 'piranha-grid::flux',
    ],

    //...
];
```

Source the theme files in your CSS:

```css
@import "tailwindcss";

@source '../../vendor/piranha-software/livewire-grid/resources/views/themes/flux'; // [!code focus]
```

If you have published the views, source `resources/views/vendor/piranha-grid`
too.

## Multiselect Filters

For Flux Pro, the theme uses the `listbox` `flux:select` variant for multiselect
filters.

For the free version, the `multiselect` filter can be automatically enhanced
with [Tom Select](https://tom-select.js.org).

The theme includes a small view, `support/tom-select`, that sets the colours of
Tom Select's dropdown to match Flux's colour palette:

```blade
@include("piranha-grid.theme::support.tom-select")
```

## Customising

The theme sets default classes that you can add to or replace with
[theme classes](configure.md#theme-classes), for example:

```php
$this->themeClass('toolbar', 'mb-6');
```

For larger changes, you can
[publish and override the views](configure.md#overriding-views).
