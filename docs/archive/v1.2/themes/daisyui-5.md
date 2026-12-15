---
title: DaisyUI 5 Theme
description: A DaisyUI 5 (Tailwind CSS 4) theme for PiranhaGrid.
---

# DaisyUI 5

The `daisyui` theme uses DaisyUI 5's component classes, so a grid follows your
DaisyUI theme, including light and dark modes.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`daisyui` theme needs:

- Tailwind CSS 4
- DaisyUI 5

## Setup

Add the theme to your stack in `config/piranha-grid.php`:

```php
return [
    //...

    'themes' => [ // [!code focus]
        'daisyui' => 'piranha-grid::daisyui', // [!code focus]
    ]; // [!code focus]

    //...
];
```

Source the theme files in your CSS:

```css
@import "tailwindcss";
@plugin 'daisyui';

@source '../../vendor/piranha-software/livewire-grid/resources/views/themes/daisyui'; // [!code focus]
```

If you have published the views, source `resources/views/vendor/piranha-grid`
too.

## DaisyUI Themes

The grid takes its colours from the active DaisyUI theme. To use a different
DaisyUI theme for one grid, set `data-theme` on its root element with
[`withAttribute()`](configure.md#grid-attributes):

```php
protected function configure(): void
{
    $this->withAttribute('data-theme', 'retro');
}
```

## Tags

**Available styles**: `primary`, `secondary`, `accent`, `neutral`, `ghost`,
`error`, `warning`, `success`, and `info`.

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
$this->themeClass('table', 'table-zebra');
```

For larger changes, you can
[publish and override the views](configure.md#overriding-views).
