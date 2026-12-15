---
title: Grid Columns
description:
  Grid columns describe how to configure and render columns in a PiranhaGrid.
---

# Grid Columns

Columns are configured in the `configure()` method and describe how PiranhaGrid
reads, queries, and renders its data.

## Basics

```php
$this->column(name: 'name', label: 'Name');
```

The column `name` is how it's identified in the grid, and must be unique.

The column `type` defaults to `text`. You can specify a `type` with the third
argument:

```php
$this->column(name: 'email', label: 'Email', type: 'email');
```

Multiple types are included, and custom types are supported, see
[Column Types](#column-types).

It your dataset uses a different field name, you can specify it with `field()`:

```php
$this
    ->column(name: 'joined', label: 'Joined', type: 'datetime')
    ->field('created_at');
```

Dot notation is supported for array traversal and Eloquent relations:

```php
$this
    ->column(name: 'role', label: 'Role')
    ->field('roles.name');
```

The `field` is also the default key for sorting and filtering.

## Appearance

You can add custom classes to the column's cells with `class()`:

```php
$this
    ->column(name: 'name', label: 'Name')
    ->class('font-bold');
```

`class()` uses Laravel's `Arr::toCssClasses()` under the hood, so you can pass a
string, an array of strings, or an associative array of `['class' => bool]`.

If you wish to override the column's view entirely, use `view()`:

```php
$this
    ->column(name: 'name', label: 'Name')
    ->view('columns.name', ['extra' => 'stuff']);
```

## Labels

The label is the column's heading content. You can use `label()` for finer
control:

```php
$this
    ->column(
        name: 'name',
        label: $this
            ->label('Name', type: 'text')
            ->class('font-bold'),
    );
```

Labels, like columns also support custom types and views:

```php
$this
    ->column(
        name: 'name',
        label: $this
            ->label('Name')
            ->view('labels.name', ['something' => 'awesome']),
    );
```

See [Label Types](#label-types) for more.

## Transformations

The dataset may not provide the exact value you want to render. Use
`transform()` to change it:

```php
$this
    ->column(name: 'joined', label: 'Joined', type: 'datetime')
    ->transform(fn (Carbon $value) => (object) [
        'value' => $value,
        'format' => 'Y-m-d',
    ]);
```

In this example, the `datetime` column accepts a `Carbon` compatible value or a
data `object`. We use `transform()` to wrap our `Carbon` value in a data
`object`.

`transform()` accepts a `Closure` of `fn ($value, $row, $column) => mixed`. The
return value must be compatible with values supported by the column's `type`.

See [Column Types](#column-types) for more information.

## Empty Values

An empty column is not rendered by default, instead the `noValue()` string is
shown:

```php
$this->noValue('-'); // defaults to '-'
```

You can override this behaviour with `renderEmpty()` on your column:

```php
$this
    ->column(name: 'name', label: 'Name')
    ->view('columns.name')
    ->renderEmpty();
```

## Sorting and Filtering

### Sorting

To make a column sortable, use `sortable()`:

```php
$this
    ->column(name: 'name', label: 'Name')
    ->sortable();
```

See [Sorting](../digging-deeper/sorting.md) for more information.

### Filtering

To add filtering to a column, use `filter()`:

```php
$this
    ->column(name: 'name', label: 'Name')
    ->filter();
```

`filter()` uses the column's `type` to determine the filter `type` by default.

See [Filtering](../digging-deeper/filtering.md) for more information.

## Relational Values

For Eloquent queries, a dotted `field` is inferred to be a relation if its first
segment is a relationship method on the model.

Relationships must be loaded in order for the grid to display them, use
`applyEagerLoads()` to automatically apply them:

```php
protected function dataset(): LengthAwarePaginator
{
    $query = User::query()
        |> $this->applyEagerLoads(...) // [!code focus]
        |> $this->applyQueryFilters(...);

    $query->paginate(25)
}
```

## Column Types

PiranhaGrid includes the following column types:

| Type         | Supported Values                                                                                                                                                             |
| ------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `text`       | Plain text.                                                                                                                                                                  |
| `link`       | A URL string, or an array / object with `href` and optional `text`. Plus arbitrary attributes, such as `target`, `rel`, or `class`.                                          |
| `email`      | An email address, or an array / object with `email` and optional `text`. Plus arbitrary attributes.                                                                          |
| `tags`       | One value or a list. Each is a string, or an array / object with `text` and optional styling keys, such as `style`, `size`, `class`, and `color`. Plus arbitrary attributes. |
| `view`       | A `View` or `Htmlable`.                                                                                                                                                      |
| `datetime`   | A `Carbon` compatible value, or an array / object with `value` and optional `format`.                                                                                        |
| `datetime.*` | A `Carbon` compatible value. Formats are `.date`, `.day-date`, and `.diff`.                                                                                                  |

### Custom Columns

Of course, you can add your own types in `config/piranha-grid.php` under
`columns`, or create them on the fly with the column's `view()` method.

See [Custom Column Types](../extending/columns.md) for more information.

## Label Types

PiranhaGrid includes the following label types:

| Type   | Supported Values |
| ------ | ---------------- |
| `text` | Plain text.      |

### Custom Types

Of course, you can add your own types in `config/piranha-grid.php` under
`labels`, or create them on the fly with the label's `view()` method.

See [Custom Label Types](../extending/labels.md) for more information. $

## Columns API

The following methods are available on the grid for working with columns:

| Method                                                              | Visibility | Description                                                            |
| ------------------------------------------------------------------- | ---------- | ---------------------------------------------------------------------- |
| `column(string $name, string\|Label $label, string $type = 'text')` | protected  | Defines a column. Returns the `Column` for chaining.                   |
| `getColumns()`                                                      | protected  | Returns the defined columns, keyed by name.                            |
| `getSortableColumns()`                                              | protected  | Returns the columns that are sortable.                                 |
| `getColumnValue(mixed $row, string $field)`                         | protected  | Reads a field from a row, supporting dot notation.                     |
| `applyEagerLoads(Builder\|Relation $query)`                         | protected  | Eager loads the relations behind dotted column fields.                 |
| `noValue()`                                                         | protected  | Returns the string shown for empty values, defaults to `-`.            |
| `shouldRender(mixed $value, mixed $row, Column $column)`            | protected  | Determines if a column is rendered for a value, override to customise. |

The following methods are available on the column returned by `column()`:

| Method                                                  | Description                                                                                            |
| ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| `field(string $name)`                                   | Sets the dataset field, defaults to the column name.                                                   |
| `class(string\|array $classes)`                         | Adds classes to the column's cells.                                                                    |
| `view(string $view, array $data)`                       | Overrides the column's view.                                                                           |
| `transform(Closure $callback)`                          | Transforms the value before rendering, `fn ($value, $row, $column) => mixed`.                          |
| `renderEmpty()`                                         | Renders the column even when the value is empty.                                                       |
| `sortable(Closure\|string\|null $by)`                   | Makes the column sortable, optionally by another column or with a closure.                             |
| `sortKey(?Closure $key, bool $caseInsensitive = false)` | Makes the column sortable, using `fn ($row) => mixed` for collections.                                 |
| `filter(?string $label, ?string $type)`                 | Adds a filter to the column and returns the `Filter`. See [Filtering API](filtering.md#filtering-api). |
