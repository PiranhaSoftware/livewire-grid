---
title: Flowbite 4 Theme
description: A Flowbite 4 (Tailwind CSS 4) theme for PiranhaGrid.
---

# Flowbite 4

The `flowbite` theme uses Flowbite 4's component classes, so a grid follows your
Flowbite theme.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`flowbite` theme needs:

- Tailwind CSS 4
- Flowbite 4

## Setup

Add the theme to your stack in `config/piranha-grid.php`:

```php
return [
    //...

    'themes' => [ // [!code focus]
        'flowbite' => 'piranha-grid::flowbite', // [!code focus]
    ]; // [!code focus]

    //...
];
```

Source the theme files in your CSS:

```css
@import "tailwindcss";

@source '../../vendor/piranha-software/livewire-grid/resources/views/themes/flowbite'; // [!code focus]
```

If you have published the views, source `resources/views/vendor/piranha-grid`
too.

## Tags

**Available styles**: `brand`, `gray`, `tertiary`, `quaternary`, `alternative`,
`danger`, `warning`, `success`, and `info`.

**Available sizes**: `sm`, `md`, and `lg`.

Set the style to `false` for a plain tag with no background or border.

## Multiselect Filters

The `multiselect` filter is automatically enhanced with
[Tom Select](https://tom-select.js.org) when `window.TomSelect` is available.

The theme includes a small view, `support/tom-select`, that sets the colours of
Tom Select's dropdown to match DaisyUI's colour palette:

```blade
@include("piranha-grid.theme::support.tom-select")
```

## Customising

The theme sets default classes that you can add to or replace with
[theme classes](configure.md#theme-classes), for example:

```php
$this->themeClass('table', 'shadow-md');
```

For larger changes, you can
[publish and override the views](configure.md#overriding-views).
