---
title: Custom Columns
description: Add your own column types to PiranhaGrid with a Blade view.
---

# Custom Columns

A column type is a Blade view that renders one cell. Adding your own is as
simple as creating a view and adding one line of config.

## Creating a Column Type

Create a view that renders `$value`:

```blade
{{-- resources/views/columns/money.blade.php --}}
@php
  $formatter = new NumberFormatter("en_GB", NumberFormatter::CURRENCY);
@endphp

{{ $formatter->formatCurrency($value, "GBP") }}
```

Register it in `config/piranha-grid.php` under `columns`, mapping the type name
to the view:

```php
'columns' => [
    // ...
    'money' => 'columns.money', // [!code focus]
],
```

Alternatively, you can register it in code, such as from a service provider:

```php
use Piranha\Grid\Models\Column;

Column::addType('money', 'columns.money');
```

Then use the type on a column:

```php
$this->column('price', 'Price', type: 'money');
```

Registering an existing name, such as `text`, replaces the bundled type. The
views of the bundled types are in `piranha-grid.theme::columns.*`, so they
follow the [theme stack](../themes/configure.md#theme-stack).

## View Data

A column view receives:

| Variable  | Description                            |
| --------- | -------------------------------------- |
| `$value`  | The cell's value, after `transform()`. |
| `$row`    | The row.                               |
| `$column` | The `Column`.                          |

It also receives the grid's
[view data and helpers](../themes/configure.md#view-data-and-helpers), including
anything from `viewData()`.

## Complex Values

`$value` can be anything that `transform()` returns, so a column can pass an
array of options to its view:

```php
$this
    ->column('price', 'Price', type: 'money')
    ->transform(fn (int $pence, Order $order) => [
        'amount' => $pence / 100,
        'currency' => $order->currency,
    ]);
```

`$normalizeData()` turns a string into an object with the default property, an
array into an object, and anything else into an empty object.

```blade
{{-- resources/views/columns/money.blade.php --}}
@php
  $money = $normalizeData($value, "amount");

  $money->currency ??= "GBP";
@endphp

{{ new NumberFormatter(
    "en_GB",
    NumberFormatter::CURRENCY,
)->formatCurrency($money->amount, $money->currency) }}
```

## Empty Values

The grid decides whether a cell is empty before your view is rendered, and shows
`$noValue` instead, so your view only needs to handle values. To render a view
for empty values too, use `renderEmpty()`:

```php
$this->column('notes', 'Notes', type: 'money')->renderEmpty();
```

## Overriding a Single Column

To use a view for one column only, without registering a type, use `view()`:

```php
$this->column('price', 'Price')->view('columns.price', ['currency' => 'GBP']);
```

## Styling

Use `$renderThemeClass()` and a `pg-` class in your view, so that users can
customise the classes with `themeClass()`:

```blade
<span @class([
    "pg-columns__money",
    $renderThemeClass("columns.money", "font-mono"),
])>
  {{ $value }}
</span>
```
