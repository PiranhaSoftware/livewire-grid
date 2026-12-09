---
title: Tailwind 4 Theme
description:
  A Tailwind CSS 4 theme for PiranhaGrid that uses its own colour palette.
---

# Tailwind 4

The `tailwind` theme styles the grid with Tailwind CSS 4 utilities. It uses its
own set of `grid-*` colours, so that you can match it to your brand without
touching the views.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`tailwind` theme needs:

- Tailwind CSS 4

## Setup

Add the theme to your stack in `config/piranha-grid.php`:

```php
return [
    //...

    'themes' => [ // [!code focus]
        'tailwind' => 'piranha-grid::tailwind', // [!code focus]
    ]; // [!code focus]

    //...
];
```

Source the theme files in your CSS:

```css
@import "tailwindcss";

@source '../../vendor/piranha-software/livewire-grid/resources/views/themes/tailwind'; // [!code focus]
```

If you have published the views, source `resources/views/vendor/piranha-grid`
too.

## Colour Palette

The theme reads its colours from the `grid-*` colours. Define them in your
`@theme`:

```css
@theme {
  --color-grid-100: light-dark(
    oklch(98% 0.003 247.858),
    oklch(12% 0.042 264.695)
  );
  --color-grid-200: light-dark(
    oklch(96% 0.007 247.896),
    oklch(20% 0.042 265.755)
  );
  --color-grid-300: light-dark(
    oklch(92% 0.013 255.508),
    oklch(27% 0.041 260.031)
  );
  --color-grid-content: light-dark(
    oklch(20% 0.042 265.755),
    oklch(96% 0.007 247.896)
  );
  --color-grid-primary: oklch(45% 0.24 277.023);
  --color-grid-primary-content: oklch(93% 0.034 272.788);
  --color-grid-secondary: oklch(51% 0.253 323.949);
  --color-grid-secondary-content: oklch(95% 0.037 318.852);
  --color-grid-accent: oklch(52% 0.223 3.958);
  --color-grid-accent-content: oklch(94% 0.028 342.258);
  --color-grid-neutral: oklch(37% 0.044 257.287);
  --color-grid-neutral-content: oklch(96% 0.007 247.896);
}
```

Using the `light-dark()` function allows you to define a light and dark mode
colour for each variable.

| Colour                                     | Used for                                             |
| ------------------------------------------ | ---------------------------------------------------- |
| `grid-100`                                 | Filter inputs, and `ghost` tags.                     |
| `grid-200`                                 | The table heading.                                   |
| `grid-300`                                 | Borders, buttons, and the default tag.               |
| `grid-content`                             | Text on the colours above.                           |
| `grid-primary`, `grid-primary-content`     | The current page, button hovers, and `primary` tags. |
| `grid-secondary`, `grid-secondary-content` | `secondary` tags.                                    |
| `grid-accent`, `grid-accent-content`       | `accent` tags.                                       |
| `grid-neutral`, `grid-neutral-content`     | `neutral` tags.                                      |

## Tags

**Available styles**: `primary`, `secondary`, `accent`, `neutral`, `ghost`,
`danger`, `warning`, `success`, and `info`.

**Available sizes**: `sm`, `md`, and `lg`.

Set the style to `false` for a plain tag with no background or border.

## Multiselect Filters

The `multiselect` filter is automatically enhanced with
[Tom Select](https://tom-select.js.org) when `window.TomSelect` is available.

The theme includes a small view, `support/tom-select`, that sets the colours of
Tom Select's dropdown to match the Tailwind theme's colour palette:

```blade
@include("piranha-grid.theme::support.tom-select")
```

## Customising

The theme sets default classes that you can add to or replace with
[theme classes](configure.md#theme-classes), for example:

```php
$this->themeClass('table', 'shadow-lg');
```

For larger changes, you can
[publish and override the views](configure.md#overriding-views).
