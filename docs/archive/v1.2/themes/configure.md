---
title: Configuring Themes
description:
  Configure the theme stack, switch themes at runtime, and customise how your
  PiranhaGrid is rendered.
---

# Configuring Themes

Themes control how a PiranhaGrid is rendered. PiranhaGrid ships with several,
and they can be configured globally, per grid, or overridden view-by-view.

To create a theme of your own, see [Custom Themes](../extending/themes.md).

## Theme Stack

Themes are registered in `config/piranha-grid.php`:

```php
retrun [
    //...

    'themes' => [ // [!code focus]
        'daisyui' => 'piranha-grid::daisyui', // [!code focus]
        'tailwind' => 'piranha-grid::tailwind', // [!code focus]
        // semantic is automatically registered [!code focus]
    ], // [!code focus]

    //...
];
```

The first theme listed is the default, so the example above renders every grid
with `daisyui` first.

Themes are _stacked_. When a view isn't found in the active theme, PiranhaGrid
looks in the next theme in the stack. A theme can therefore be a partial
override, only providing the views it changes.

## Semantic Fallback

The `semantic` theme is always registered as the last theme in the stack. It
provides a complete set of views as a fallback.

Semantic is completely unstyled and provides only standardised classes for every
element.

The `semantic` theme doesn't include a pagination view of its own. Links are
rendered using Laravel's default paginator renderer.

## Overriding Views

To customise bundled themes, you can publish them with:

```shell
php artisan vendor:publish --tag=piranha-grid-views
```

They are published to `resources/views/vendor/piranha-grid/`. A published copy
of does not stack, but instead overrides the original's views.

Themes are typically structured like this:

| Path                   | Renders                                                               |
| ---------------------- | --------------------------------------------------------------------- |
| `table.blade.php`      | The table, and `table/` for its `thead`, `tbody`, `tfoot`, and cells. |
| `toolbar.blade.php`    | The default toolbar.                                                  |
| `no-records.blade.php` | The empty, and no results, states.                                    |
| `columns/`             | Column types, such as `text`, `link`, `tags`, and `actions`.          |
| `labels/`              | Label types.                                                          |
| `components/`          | Shared components, such as `link` and `tags`.                         |
| `filters/`             | Filter inputs, such as `text`, `number`, and `date`.                  |
| `concerns/`            | Views for the traits, such as sorting, filtering, and search.         |
| `pagination.blade.php` | The pagination links.                                                 |

If you only need to customise particular views, or themes, you can delete the
other published views. PiranhaGrid will fall back to the original theme's views,
and then through the stack.

## View Data and Helpers

Every theme view receives the grid's view data. This includes:

| Variable             | Description                                               |
| -------------------- | --------------------------------------------------------- |
| `$dataset`           | The dataset returned by `dataset()`.                      |
| `$columns`           | The grid's columns.                                       |
| `$tableName`         | The unique name of the grid.                              |
| `$noValue`           | The string shown for empty values.                        |
| `$noRecordsMessage`  | The message shown when the dataset is empty.              |
| `$noResultsMessage`  | The message shown when a filter or search has no results. |
| `$elementAttributes` | The attributes added with `withAttribute()`.              |
| `$hasPages`          | True if the dataset has more than one page.               |

You can also return extra data for every view by overriding `viewData()` in your
grid:

```php
protected function viewData(): array
{
    return ['currency' => 'GBP'];
}
```

Additionally, the standard concerns add the following extra data:

| View         | Variables                                                                 |
| ------------ | ------------------------------------------------------------------------- |
| Actions      | `$row`, `$column`                                                         |
| Column types | `$value`, `$row`, `$column`                                               |
| Label types  | `$label`, `$column`                                                       |
| Filters      | `$filter`, `$column`, `$i` (filter position), `$operator`, `$constraints` |

### `$renderTheme()`

Use `$renderTheme()` to render a theme view:

```blade
{!! $renderTheme("concerns.search.toolbar.form", [
    "some" => "optinal data",
]) !!}
```

### `$hasConcern()`

Use the `$hasConcern()` helper to ensure your theme adapts to the grid's
features:

```blade
@if ($hasConcern("sorting") && $column->sortable)
  {!! $renderTheme("concerns.sorting.label", compact("column")) !!}
@else
  {!! $renderLabel($column->label, $column) !!}
@endif
```

### Helper Functions

A number of useful helper function are also included in every view:

| Helper                                       | Description                                                                                                                                       |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$renderTheme($view, $data = [])`            | Renders a theme view, such as `'table.thead'`. Falls through the stack.                                                                           |
| `$renderThemeClass($element, $default = '')` | Renders the classes for an element. See [Theme Classes](#theme-classes).                                                                          |
| `$hasConcern($name)`                         | True if the grid uses a feature: `sorting`, `filtering`, `advanced-filtering`, `search`, `toolbar`, `actions`, `pages`, and so on.                |
| `$renderToolbar()`                           | Renders the toolbar.                                                                                                                              |
| `$renderColumn($value, $row, $column)`       | Renders a column's cell.                                                                                                                          |
| `$renderLabel($label, $column)`              | Renders a column's label.                                                                                                                         |
| `$renderActions($row, $column)`              | Renders the actions for a row.                                                                                                                    |
| `$transformColumn($row, $column)`            | Reads a column's value from a row, with `transform()` applied. See [Column Transformations](../digging-deeper/columns.md#transformations)         |
| `$shouldRenderColumn($value, $row, $column)` | True if a value should be rendered, rather than `$noValue`.                                                                                       |
| `$columnKey($column)`                        | A unique `wire:key` for a column.                                                                                                                 |
| `$rowKey($row, $column = null)`              | A unique `wire:key` for a row, or a cell.                                                                                                         |
| `$normalizeData($data, $defaultProp)`        | Normalises a string, array, or object into an object.                                                                                             |
| `$generateAttributes($data, $except = [])`   | Renders the remaining properties of an object as HTML attributes.                                                                                 |
| `$getAttributeBag($data, $except = [])`      | Returns a `ComponentAttributeBag` so you can use the Blade Component `$attributes` variable, e.g. `$attributes->merge(['class' => 'class-name')`. |

Additionally, the following helpers are added by the standard concerns:

| Feature            | Helpers                                                                                                                                                                                                                                                                    |
| ------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Sorting            | `$multiSort`, `$toggleSortAction($column)`, `$sortDir($column)`                                                                                                                                                                                                            |
| Filtering          | `$hasActiveFilters`, `$renderFilter($column)`, `$renderFilterErrors($column, $i)`, `$filterValueKey($column, $i)`                                                                                                                                                          |
| Advanced filtering | The filtering helpers, plus `$filterModalId($column)`, `$hasFiltersApplied($column)`, `$filterModeKey($column)`, `$filterModeOptions`, `$filterAddAction($column)`, `$filterRemoveAction($column, $i)`, `$filtersByColumn($column)`, and `$filterOperatorKey($column, $i)` |
| Search             | `$hasActiveSearch`                                                                                                                                                                                                                                                         |
| Pagination         | `$hasPages`, `$scrollToTopOnPagination`                                                                                                                                                                                                                                    |

Only the helpers for the features a grid uses are available, so be sure to guard
them with `$hasConcern()`.

## Runtime Themes

With `useTheme()` in `configure()` you can render a single grid in another
theme:

```php
protected function configure(): void
{
    $this->useTheme('flowbite'); // [!code focus]

    $this->column('name', 'Name');
}
```

The theme must be registered in `config/piranha-grid.php` to be used.

A runtime theme is stacked on top of the default theme.

### Additional Themes

Themes that are not part of your main stack can be registered in
`config/piranha-grid.php` as `additional_themes`:

```php
return [
    //...

    'additional_themes' => [ // [!code focus]
        'invitations' => resource_path('views/piranha-grid/invitations'), // [!code focus]
    ], // [!code focus]

    //...
];
```

## Theme Classes

Themes set their own classes on each element. You can add to them, or replace
them, with `themeClass()` in `configure()`.

By default, the classes are appended to the theme's:

```php
$this->themeClass('toolbar', classes: 'mb-2');
```

Or you can replace them entirely:

```php
$this->themeClass('table', classes: 'my-table', replace: true);
```

`themeClass()` uses Laravel's `Arr::toCssClasses()` under the hood, so you can
pass a string, an array of strings, or an associative array of
`['class' => bool]`.

```php
$this->themeClass('table.tbody.tr', [
    'hover:bg-base-200',
    'opacity-50' => $this->isReadOnly(),
]);
```

Theme classes apply to the whole grid. To style individual cells, you can use
[column `class()`](../digging-deeper/columns.md#appearance).

### Theme Class Keys

The following class keys are in general use, but be sure to check the theme if
you encounter issues:

**Grid and table**

| Key                        | Element                                               |
| -------------------------- | ----------------------------------------------------- |
| `piranha-grid`             | The grid's root element.                              |
| `table.outer-container`    | The wrapper around the table container (some themes). |
| `table.container`          | The table's container.                                |
| `table`                    | The `table`.                                          |
| `table.thead`              | The `thead`.                                          |
| `table.thead.th`           | Each heading cell.                                    |
| `table.tbody`              | The `tbody`.                                          |
| `table.tbody.tr`           | Each row.                                             |
| `table.tbody.tr.td`        | Each cell.                                            |
| `table.tfoot`              | The `tfoot`, which holds the pagination.              |
| `table.tfoot.tr`           | The `tfoot` row.                                      |
| `table.tfoot.tr.td`        | The `tfoot` cell.                                     |
| `values.value`             | The wrapper around a cell's value.                    |
| `values.no-value`          | The `$noValue` placeholder for an empty cell.         |
| `no-records`               | The empty and no results message.                     |
| `no-records.reset-filters` | The "Reset filters" link in the no results message.   |
| `no-records.reset-search`  | The "Reset search" link in the no results message.    |

**Toolbar and Search**

| Key                 | Element                                     |
| ------------------- | ------------------------------------------- |
| `toolbar`           | The toolbar.                                |
| `toolbar.filtering` | The filter controls in the toolbar.         |
| `toolbar.search`    | The search form's wrapper in the toolbar.   |
| `search`            | The search form.                            |
| `search.input`      | The search input.                           |
| `search.submit`     | The search submit button.                   |
| `search.loading`    | The search loading indicator (some themes). |

**Columns, Labels, and Components**

| Key                   | Element                                    |
| --------------------- | ------------------------------------------ |
| `columns.actions`     | The wrapper around a row's actions.        |
| `labels.actions`      | The actions column's heading.              |
| `labels.text`         | A `text` label.                            |
| `components.link`     | Links, in `link` and `email` columns.      |
| `components.tags`     | The wrapper around a `tags` column's tags. |
| `components.tags.tag` | Each tag.                                  |

**Sorting**

| Key                       | Element                                      |
| ------------------------- | -------------------------------------------- |
| `sorting-label`           | The button around a sortable column's label. |
| `sorting-label.asc-icon`  | The ascending indicator.                     |
| `sorting-label.desc-icon` | The descending indicator.                    |
| `sorting-label.sort-icon` | The indicator for an unsorted column.        |

**Filtering**

| Key                                             | Element                                        |
| ----------------------------------------------- | ---------------------------------------------- |
| `filter-row`                                    | The filter row (simple filtering).             |
| `filter-row.td`                                 | Each filter cell.                              |
| `filter-row.actions`                            | The filter cell for the actions column.        |
| `filtering.toggle-filters`                      | The toggle filter row button.                  |
| `filtering.reset-filters`                       | The reset filters button.                      |
| `filtering.toggle-advanced-filters`             | The button that opens a column's filter modal. |
| `filtering.advanced-modal`                      | The advanced filter modal.                     |
| `filtering.advanced-modal.heading`              | The modal's heading.                           |
| `filtering.advanced-modal.mode`                 | The `and` / `or` mode select.                  |
| `filtering.advanced-modal.actions`              | The modal's button row (flux).                 |
| `filtering.advanced-modal.add-filter`           | The add filter button.                         |
| `filtering.advanced-modal.filter`               | Each filter row.                               |
| `filtering.advanced-modal.filter.operator`      | A filter's operator select.                    |
| `filtering.advanced-modal.filter.value`         | A filter's value input.                        |
| `filtering.advanced-modal.filter.remove-filter` | A filter's remove button.                      |
| `filtering.advanced-modal.close`                | The close button.                              |
| `filters.errors`                                | A filter's validation errors.                  |
| `filters.text-filter`                           | The `text` filter's input.                     |
| `filters.number-filter`                         | The `number` filter's wrapper.                 |
| `filters.number-filter.min-input`               | The `number` filter's minimum input.           |
| `filters.number-filter.max-input`               | The `number` filter's maximum input.           |
| `filters.date-filter`                           | The `date` filter's wrapper.                   |
| `filters.date-filter.from-input`                | The `date` filter's "from" input.              |
| `filters.date-filter.to-input`                  | The `date` filter's "to" input.                |
| `filters.time-filter`                           | The `time` filter's wrapper.                   |
| `filters.time-filter.from-input`                | The `time` filter's "from" input.              |
| `filters.time-filter.to-input`                  | The `time` filter's "to" input.                |
| `filters.boolean-filter`                        | The `boolean` filter's select.                 |
| `filters.select-filter`                         | The `select` filter's select.                  |
| `filters.multiselect-filter`                    | The `multiselect` filter's wrapper.            |
| `filters.multiselect-filter.select`             | The `multiselect` filter's select.             |

## Grid Attributes

To add attributes to the grid's root element, such as `data-theme` for DaisyUI,
use `withAttribute()` in `configure()`:

```php
protected function configure(): void
{
    $this->withAttribute('data-theme', 'dark'); // [!code focus]
    $this->withAttribute('aria-label', 'Users');
}
```

The `class` is ignored, so use [theme classes](#theme-classes) with the
`piranha-grid` key instead.

## Theme API

The following methods are available for configuring themes:

| Method                                                                       | Visibility | Description                                        |
| ---------------------------------------------------------------------------- | ---------- | -------------------------------------------------- |
| `useTheme(?string $theme)`                                                   | protected  | Renders this grid with another registered theme.   |
| `themeClass(string $element, array\|string $classes, bool $replace = false)` | protected  | Adds to, or replaces, the classes for an element.  |
| `withAttribute(string $name, string\|bool $value)`                           | protected  | Adds an attribute to the grid's root element.      |
| `viewData()`                                                                 | protected  | Optional. Returns extra data for every theme view. |
