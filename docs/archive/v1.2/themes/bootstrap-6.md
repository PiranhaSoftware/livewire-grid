---
title: Bootstrap 6 Theme
description: A Bootstrap 6 theme for PiranhaGrid.
---

# Bootstrap 6

The `bootstrap` theme styles the grid with Bootstrap 6's CSS, so it follows your
Bootstrap theme.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`bootstrap` theme needs:

- Bootstrap 6

## Setup

Add the theme to your stack in `config/piranha-grid.php`:

```php
return [
    //...

    'themes' => [ // [!code focus]
        'bootstrap' => 'piranha-grid::bootstrap', // [!code focus]
    ]; // [!code focus]

    //...
];
```

## Tags

**Available styles**: `primary`, `secondary`, `accent`, `neutral`, `inverse`,
`ghost`, `error`, `warning`, `success`, and `info`.

**Available sizes**: `sm`, `md`, and `lg`.

Set the style to `false` for a plain tag with no background or border.

## Multiselect Filters

The `multiselect` filter is automatically enhanced with
[Tom Select](https://tom-select.js.org) when `window.TomSelect` is available.

The theme includes a small view, `support/tom-select`, that sets the colours of
Tom Select's dropdown to match Bootstrap's colour palette:

```blade
@include("piranha-grid.theme::support.tom-select")
```

## Customising

The theme sets default classes that you can add to or replace with
[theme classes](configure.md#theme-classes), for example:

```php
$this->themeClass('table', 'table-striped');
```

For larger changes, you can
[publish and override the views](configure.md#overriding-views).
