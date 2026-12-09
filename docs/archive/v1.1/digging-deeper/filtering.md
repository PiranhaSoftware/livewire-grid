---
title: Filtering Data
description:
  Adding filters to your PiranhaGrid couldn't be easier with the `HasFiltering`
  trait.
---

# Filtering Data

Filtering is an opt-in feature. To enable it, add the `HasFiltering` or
`HasAdvancedFiltering` trait to your grid, and `configure()` your filterable
columns:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasFiltering; // [!code focus]

final class UsersGrid extends Component
{
    use HasFiltering; // [!code focus]

    protected function configure(): void // [!code focus]
    {
        $this->column('name', 'Name')->filter(); // [!code focus]
    }

    protected function dataset(): LengthAwarePaginator
    {
        return $this->applyQueryFilters(User::query())->paginate();
    }
}
```

Two filtering modes are supported: [simple filtering](#simple-filtering) and
[advanced filtering](#advanced-filtering). The default mode is simple filtering.

## Filter Operators

Each filter type provides a number of supported operators. For example, `text`
filters support `contains`, `equals`, `starts_with`, and `ends_with`.

```php
$this
    ->column('name', 'Name', type: 'text')
    ->filter(); // defaults to `text` because the column type is `text`
```

By default, simple filtering starts with the first operator of the filter type.
You can use `defaultOperator()` explicitly set a default:

```php
$this
    ->column('name', 'Name')
    ->filter()
    ->defaultOperator('equals');
```

### Limiting Operators

If you need to limit the available operators, you can use `onlyOperators()`:

```php
$this->column('age', 'Age', type: 'number')
    ->filter()
    ->onlyOperators('min', 'max');
```

### Custom Labels

You can change the label of an operator with `operator()`:

```php
$this
    ->column('name', 'Name')
    ->filter()
    ->operator('equals', label: 'Is');
```

### Custom Operators

If you need a one-off operator, you can define it with `operator()`:

```php
$this
    ->column('name', 'Name')
    ->filter()
    ->operator('regex', 'Matches', static function (mixed $subject, string $field, mixed $value) {
        if ($subject instanceof Builder || $subject instanceof EloquentBuilder) {
            $subject->where($field, 'regexp', $value);

            return;
        }

        return preg_match($value, (string) $subject) === 1;
    })
    ->defaultOperator('regex');
```

This works for query builders and collections. The `$subject` is the query
builder or the row's value for collections.

For more complex custom operators and filters, see
[Custom Filters](#custom-filters).

## Filter Params

Filter params can be used to configure additional constraints on the filter
value. For example, the `text` filter type supports `min` and `max` params to
limit the length of the filter value:

```php
$this
    ->column('name', 'Name')
    ->filter()
    ->params(['min' => 3, 'max' => 50]);
```

## Simple Filtering

This is the default filtering mode. It allows the user to apply one filter per
column, and all filters must match.

All filter types and operators are supported, and you can define your own,
however only the default operator is available for each column.

The default operator is the first operator of the filter type, or you can set it
with `defaultOperator()`.

The toolbar should be enabled to show the "Toggle Filter Row" and "Reset
Filters" buttons. You can enable the toolbar by using the `HasToolbar` trait.

See [Toolbar](../digging-deeper/toolbar.md) for more information.

## Advanced Filtering

You can enable advanced filtering with `HasAdvancedFiltering`. It allows the
user to apply multiple filters per column, combined with `and` or `or`. Each
filter type and operator is supported, and you can define your own.

The toolbar should be enabled to show the "Reset Filters" buttons. You can
enable the toolbar by using the `HasToolbar` trait.

See [Toolbar](../digging-deeper/toolbar.md) for more information.

The `HasFiltering` and `HasAdvancedFiltering` traits can not be used together.

## Applying Filters

You can apply the filters to your `dataset()` with `applyQueryFilters()` for
query builders:

```php
protected function dataset(): LengthAwarePaginator
{
    return $this->applyQueryFilters(User::query())->paginate(25); // [!code focus]
}
```

Or `applyFilters()` for collections:

```php
protected function dataset(): Collection
{
    return $this->applyFilters(collect($users)); // [!code focus]
}

```

Or, you can manually apply the filters to your query builder or collection with
`getFilters()`:

```php
protected function dataset(): Collection
{
    $this->usersService->getUsers(
        filters: $this->getFilters(),
    );
}

// `getFilters()` returns an array of filters that look something like this:
[
    'name' => [
        'mode' => 'and', // always 'and' in simple mode
        'rows' => [
            [
                'operator' => 'contains',
                'value' => 'foo',
            ],
        ],
    ],
];

// TODO no-op filters
```

## Filtering by Another Column

By default the `field` is used to determine the column to filter by, but you can
override it with `on()`:

```php
$this
    ->column('author', 'Author')
    ->filter('Author')
    ->on('users.name');
```

To override how a filter is applied to query builders, you can chain `using()`:

### Using

```php
$this->column('city', 'City')
    ->filter('City')
    ->using(fn ($query, $column, $operator, $value) => $query->where(
        DB::raw('lower(city)'), 'like', "%{$value}%",
    ));
```

The closure receives the query, the target column (from `on()` or the `field`
name), the operator, and the value. In advanced mode it is called once per row.

The `using()` closure replaces the filter entirely, so relation detection and
`throughRelation()` are not applied.

### Using Scopes

In addition to closures, you can pass an Eloquent scope name to `using()`. It is
called as `$query->{$scope}($operator, $value)`:

```php
$this
    ->column('name', 'Name')
    ->filter()
    ->using('nameIs');

// `User` model
public function scopeNameIs(Builder $query, string $operator, mixed $value): void
{
    // ...
}
```

`getFilters()` returns the same shape in both modes. Simple mode always has a
single `and` row per field:

```php
['name' => ['mode' => 'and', 'rows' => [['operator' => 'contains', 'value' => 'foo']]]]
```

## Relational Filtering

Relational filtering is supported for Eloquent queries.

A dotted `field` or `on()` column is inferred to be a relation if its first
segment is a relationship method on the model.

```php
$this
    ->column('roles.name', 'Roles', type: 'tags')
    ->filter(type: 'multiselect');

// generates a `whereHas()` query for the `roles` relation, like so:
$query->whereHas('roles', fn ($query) => $query->whereIn('name', $selected))
```

Use `throughRelation()` to set the relation explicitly:

```php
$this->column('role', 'Role')
    ->filter()
    ->throughRelation('roles', 'name');
```

### Eager loading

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

## Filter Types

PiranhaGrid comes with a number of built-in filter types, and you can define
your own. See [Custom Filter Types](../extending/filters.md) for more
information.

### Text Filter

The text filter is the default filter type for text columns. It provides a text
input for the user to enter a string.

```php
protected function configure(): void
{
    $this
        ->column('name', 'Name', type: 'text')
        ->filter()
        ->params(['min' => 3, 'max' => 50]);
}
```

It supports the following operators:

| Operator             | Description                             |
| -------------------- | --------------------------------------- |
| `contains` (default) | The value contains the filter value.    |
| `equals`             | The value is equal to the filter value. |
| `starts_with`        | The value starts with the filter value. |
| `ends_with`          | The value ends with the filter value.   |

And the following params:

| Param | Description                             |
| ----- | --------------------------------------- |
| `min` | The minimum length of the filter value. |
| `max` | The maximum length of the filter value. |

### Number Filter

The number filter provides one or two number inputs for the user to enter a
number or range of numbers.

```php
protected function configure(): void
{
    $this
        ->column('age', 'Age')
        ->filter(type: 'number');
}
```

It supports the following operators:

| Operator            | Description                                             |
| ------------------- | ------------------------------------------------------- |
| `between` (default) | The value is between the two filter values.             |
| `min`               | The value is greater than or equal to the filter value. |
| `max`               | The value is less than or equal to the filter value.    |

### Boolean Filter

The boolean filter provides a select input for the user to choose between 'Yes'
or 'No'.

```php
protected function configure(): void
{
    $this
        ->column('is_active', 'Active')
        ->filter(type: 'boolean');
}
```

It supports the following operators:

| Operator           | Description                             |
| ------------------ | --------------------------------------- |
| `equals` (default) | The value is equal to the filter value. |

### Select Filter

The select filter provides a select input for the user to choose from a list of
options.

```php
protected function configure(): void
{
    $this
        ->column('status', 'Status')
        ->filter(type: 'select')
        ->options([
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
        ]);
}
```

It supports the following operators:

| Operator           | Description                             |
| ------------------ | --------------------------------------- |
| `equals` (default) | The value is equal to the filter value. |

### Multiselect Filter

The multiselect filter provides a select input for the user to choose from a
list of options, and allows multiple selections.

```php
protected function configure(): void
{
    $this
        ->column('roles', 'Roles', type: 'tags')
        ->filter(type: 'multiselect')
        ->options([
            'admin' => 'Admin',
            'editor' => 'Editor',
            'user' => 'User',
        ]);
}
```

It supports the following operators:

| Operator       | Description                            |
| -------------- | -------------------------------------- |
| `in` (default) | The value is in the filter values.     |
| `not_in`       | The value is not in the filter values. |

#### Tom Select

Tom Select is supported as an optional dependency for multiselect filters. It
provides a better user experience over a native select input.

To enable Tom Select, install it with:

```shell
npm i tom-select
```

And it will automatically be used for all multiselect filters.

Depending on your theme, an additional CSS file may be required. Check the
theme's documentation for more information.

See the [Tom Select documentation](https://tom-select.js.org/) for more
information.

#### Flux Pro

If you have a Flux Pro licence, the `flux` theme will automatically use the
`listbox` select variant for multiselect filters.

### Date Filter

The date filter provides a date input for the user to choose a date.

```php
protected function configure(): void
{
    $this
        ->column('created_at', 'Created At', type: 'datetime')
        ->filter(type: 'date');
}
```

It supports the following operators:

| Operator            | Description                                             |
| ------------------- | ------------------------------------------------------- |
| `between` (default) | The value is between the two filter values.             |
| `on`                | The value is equal to the filter value.                 |
| `from`              | The value is greater than or equal to the filter value. |
| `until`             | The value is less than or equal to the filter value.    |

And supports the following params:

| Param      | Description                                                  |
| ---------- | ------------------------------------------------------------ |
| `min`      | The earliest date that can be selected.                      |
| `max`      | The latest date that can be selected.                        |
| `weekdays` | A list of weekdays that can be selected as integers (1 - 7). |

The values for `min` and `max` can be any value that `Carbon` can parse, such as
a date string, 'today', or a `DateTime` instance.

### Time Filter

The time filter provides a time input for the user to choose a time.

```php
protected function configure(): void
{
    $this
        ->column('shift_start', 'Shift Start')
        ->filter(type: 'time');
}
```

It supports the following operators:

| Operator            | Description                                             |
| ------------------- | ------------------------------------------------------- |
| `between` (default) | The value is between the two filter values.             |
| `from`              | The value is greater than or equal to the filter value. |
| `until`             | The value is less than or equal to the filter value.    |

## Filtering API

The following methods are available for programmatically controlling the filter
state:

| Method                                                          | Visibility | Mode     | Description                                                       |
| --------------------------------------------------------------- | ---------- | -------- | ----------------------------------------------------------------- |
| `resetFilters()`                                                | public     | Both     | Resets filters to their defaults.                                 |
| `addFilter(string $field)`                                      | public     | Advanced | Adds a filter row for a column, using its default operator.       |
| `removeFilter(string $field, int $i)`                           | public     | Advanced | Removes a filter row from a column.                               |
| `hasFilters()`                                                  | protected  | Both     | Returns true if any filters are applied.                          |
| `getFilters()`                                                  | protected  | Both     | Returns the current filter state, grouped by field.               |
| `defaultFilter(string $field, mixed $value, ?string $operator)` | protected  | Simple   | Sets the default filter for a column.                             |
| `defaultFilters(array $filters)`                                | protected  | Simple   | Sets the default filters for several columns (field => value).    |
| `applyQueryFilters(Builder\|Relation $query)`                   | protected  | Both     | Applies the current filter state to an Eloquent or query builder. |
| `applyFilters(Collection $collection)`                          | protected  | Both     | Applies the current filter state to a collection.                 |
| `getFilterRules()`                                              | protected  | Both     | Returns the current filter validation rules for the grid.         |

The following methods are available on the filter returned by `filter()`:

| Method                                                     | Description                                                                                |
| ---------------------------------------------------------- | ------------------------------------------------------------------------------------------ |
| `operator(string $name, string $label, ?Closure $handler)` | Adds or relabels an operator, optionally overriding how it is applied.                     |
| `defaultOperator(string $name)`                            | Sets the default operator for simple filtering. Throws if the operator doesn't exist.      |
| `onlyOperators(string ...$names)`                          | Exposes only a subset of the operators.                                                    |
| `on(string $column)`                                       | Filters a different column than the field.                                                 |
| `using(Closure\|string $callback)`                         | Overrides how the filter is applied to queries. A string is the name of an Eloquent scope. |
| `throughRelation(string $relation, ?string $column)`       | Applies the filter through an Eloquent relationship.                                       |
| `options(array $options)`                                  | Sets the options for `select` and `multiselect` filters.                                   |
| `optionsFrom(string $method)`                              | Uses a Livewire method to provide the options.                                             |
| `params(array $params)`                                    | Sets the filter type's params, such as `min` and `max`.                                    |
