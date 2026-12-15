---
title: Sorting Data
description:
  Adding sorting to your PiranhaGrid is easy with the `HasSorting` trait.
---

# Sorting Data

Sorting is an opt-in feature. To enable it, add the `HasSorting` trait to your
grid, and `configure()` your sortable columns:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasSorting; // [!code focus]

final class UsersGrid extends Component
{
    use HasSorting; // [!code focus]

    protected function configure(): void // [!code focus]
    {
        $this->defaultSort('name', desc: true); // [!code focus]

        $this->column('name', 'Name')->sortable(); // [!code focus]
    }

    protected function dataset(): LengthAwarePaginator
    {
        return $this->applyOrderBy(User::query())->paginate();
    }
}
```

Two sorting modes are supported: [single-column](#single-column-sorting) and
[multi-column](#multi-column-sorting). The default is single-column sorting.

## Single-Column Sorting

This is the default sorting mode. It allows the user to sort by one column at a
time, in either direction.

A default sort can be applied with `defaultSort()`. It accepts a column `field`
and an optional `desc` boolean to indicate descending order:

```php
$this->defaultSort('name', desc: true);
```

You can then just chain `sortable()` to any column you want to make sortable:

```php
$this->column('name', 'Name')->sortable();
```

## Multi-Column Sorting

You can enable multi-column sorting with `multiSort()`. It allows the user to
sort by multiple columns at once, with a tri-state toggle (`asc`, `desc`,
`null`):

The default sorts can be applied with `defaultSorts()`. It accepts an array of
column `field` and `desc` boolean pairs:

```php
$this
    ->multiSort()
    ->defaultSorts([
        'name' => 'asc',
        'age' => 'desc',
    ]);
```

Enabling sorting on a column is the same as single-column sorting, just chain
`sortable()` to any column you want to make sortable:

```php
$this->column('name', 'Name')->sortable();
$this->column('age', 'Age')->sortable();
```

## Applying Sorting

You can apply the sorts to your `dataset()` with `applyOrderBy()` for query
builders:

```php
protected function dataset(): LengthAwarePaginator
{
    return $this->applyOrderBy(User::query())->paginate(25); // [!code focus]
}
```

Or `applySortBy()` for collections:

```php
protected function dataset(): Collection
{
    return $this->applySortBy(collect($users)); // [!code focus]
}
```

## Sorting by Another Column

For Eloquent queries, the `field` is used to determine the column to sort by,
but you can override this with a string or closure passed to `sortable()`.

This is useful for sorting by a different column, or for expressions, joins, and
subqueries.

A sortable string can be a column name, a database prefixed column name, or a
dotted relation path:

```php
$this->column('author', 'Author')->sortable('users.name');
```

A closure receives the query and the direction (`asc` or `desc`) and applies the
ordering itself:

```php
$this->column('team', 'Team')->sortable(
    fn (Builder $query, string $dir) => $query->orderByRaw("lower(team) {$dir}"),
);
```

These overrides are not supported for collections, only Eloquent queries. For
collections, use [`sortKey()`](#sorting-collections) instead.

## Sorting Collections

By default, `applySortBy()` sorts by each column's `field`. Use `sortKey()` to
sort by a computed value instead. The closure receives the row:

```php
$this->column('name', 'Name')->sortKey(
    fn ($row) => "{$row->last_name} {$row->first_name}",
);
```

Pass `caseInsensitive: true` to ignore case, with or without a closure:

```php
$this->column('email', 'Email')->sortKey(caseInsensitive: true);
```

`sortKey()` makes the column sortable. It is ignored by `applyOrderBy()`.

Values are compared as follows:

- `null` sorts first (last when descending).
- Numbers, strings, booleans, and dates of the same kind are compared naturally.
  Numeric strings compare numerically.
- Backed enums are compared by their value.
- Other mixed scalars and `Stringable` objects are compared as strings, so `10`
  sorts before `'9'`.
- Anything else is treated as equal. Ties keep their original order.

## Sorting API

The following methods are available for programmatically controlling the sort
state:

| Method                                           | Visibility | Description                                             |
| ------------------------------------------------ | ---------- | ------------------------------------------------------- |
| `sortBy(string $field, ?string $dir)`            | public     | Sorts by a single column.                               |
| `toggleSort(string $field)`                      | public     | Toggles the sort direction for a single column.         |
| `resetSorts()`                                   | public     | Resets all sorts to the default state.                  |
| `hasSorts()`                                     | protected  | Returns true if any sorts are applied.                  |
| `getSorts()`                                     | protected  | Returns the current sort state.                         |
| `multiSort()`                                    | protected  | Enables multi-column sorting.                           |
| `isMultiSort()`                                  | protected  | Returns true if multi-column sorting is enabled.        |
| `defaultSort(string $field, bool $desc = false)` | protected  | Sets the default sort for single-column sorting.        |
| `defaultSorts(array $sorts)`                     | protected  | Sets the default sorts for multi-column sorting.        |
| `applyOrderBy(Builder $query)`                   | protected  | Applies the current sort state to an Eloquent query.    |
| `applySortBy(Collection $collection)`            | protected  | Applies the current sort state to a collection.         |
| `getSortRules()`                                 | protected  | Returns the current sort validation rules for the grid. |
