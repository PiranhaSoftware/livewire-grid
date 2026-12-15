---
title: Semantic Theme
description:
  The unstyled, semantic HTML theme that every other PiranhaGrid theme falls
  back to.
---

# Semantic

The `semantic` theme renders plain, unstyled, semantic HTML. It dows not require
a CSS framework, and the fallback in every theme stack.

See [Configuring Themes](configure.md) for how themes are stacked.

## Additional Requirements

In additional to
[PiranhaGrid's requirements](../getting-started/install.md#requirements), the
`semantic` theme needs:

- nothing

It's recommended to add `x-cloak` to your CSS to hide elements until Alpine.js
is loaded though:

```css
[x-cloak] {
  display: none !important;
}
```

## Setup

`semantic` is registered automatically. Just set it as the default theme in
`config/piranha-grid.php`:

```php
return [
    //...

    'theme' => 'semantic', // [!code focus]

    //...
];
```

Or apply it per grid with `useTheme('semantic')`.

## Styling

Every element has a `pg-` class, in the form `pg-{component}` or
`pg-{component}__{element}`. For example:

| Class                         | Element                             |
| ----------------------------- | ----------------------------------- |
| `piranha-grid`                | The grid's root element.            |
| `pg-toolbar`                  | The toolbar.                        |
| `pg-toolbar__filtering`       | The filter controls in the toolbar. |
| `pg-toolbar__search`          | The search form's wrapper.          |
| `pg-search__input`            | The search input.                   |
| `pg-filter-row`               | The filter row.                     |
| `pg-filtering__reset-filters` | The reset filters button.           |
| `pg-sorting-label`            | A sortable column's heading button. |
| `pg-pagination`               | The pagination cell.                |
| `pg-no-records`               | The empty and no results message.   |
| `pg-components__tags__tag`    | A tag in a `tags` column.           |

The bundled themes are all generally consistent in their use of classes.

### State

Some elements may use additional classes to indicate state or style. For
example:

| Element                    | Class                                                       |
| -------------------------- | ----------------------------------------------------------- |
| Tags                       | `style-{style}` and `size-{size}`, such as `style-primary`. |
| The advanced filter modal  | `open` when the modal is open.                              |
| The advanced filter button | `active` when the column has filters applied.               |
| The toggle filter row icon | `active` when the filter row is visible.                    |
| A sorting or filter button | `loading` while its request is running.                     |

## Multiselect Filters

The `multiselect` filter is automatically enhanced with
[Tom Select](https://tom-select.js.org) when `window.TomSelect` is available.

The theme includes a small view, `support/tom-select`, that sets the colours of
Tom Select's dropdown from the page's colour scheme:

```blade
@include("piranha-grid.theme::support.tom-select")
```

## Pagination

This theme using Laravel's built-in pagination views.
