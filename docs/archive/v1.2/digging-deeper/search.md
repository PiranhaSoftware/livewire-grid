---
title: Searching Data
description:
  Adding search to your PiranhaGrid is easy with the `HasSearch` trait.
---

# Searching Data

Search is an opt-in feature. To enable it, add the `HasSearch` trait to your
grid, and use `getSearch()` in your `dataset()`:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch; // [!code focus]

final class UsersGrid extends Component
{
    use HasSearch; // [!code focus]

    protected function configure(): void
    {
        $this->minSearchChars(2); // [!code focus]

        $this->column('name', 'Name');
        $this->column('email', 'Email');
    }

    protected function dataset(): LengthAwarePaginator
    {
        $search = $this->getSearch(); // [!code focus]

        // ...
    }
}
```

`HasSearch` only captures the search query. Unlike sorting and filtering, it
doesn't have an any `apply` method. The search implementation is left open to
you. See [Applying Search](#applying-search) for examples.

## Search Input

The search input is rendered in the toolbar by default, so you'll need to add
the `HasToolbar` trait to show it.

See [Toolbar](../digging-deeper/toolbar.md) for more information.

## Minimum Characters

Search queries are ignored until the input reaches a minimum length. The default
is `3`, and you can change it with `minSearchChars()`:

```php
protected configure(): void
{
    $this->minSearchChars(2); // [!code focus]
}
```

## Getting the Search

`getSearch()` returns the current search query as a string, or `null` when:

- the query is empty,
- the query is shorter than the minimum length, or
- the query failed validation.

Always handle the `null` case by returning the unsearched dataset:

```php
protected function dataset(): LengthAwarePaginator
{
    $search = $this->getSearch(); // [!code focus]

    if ($search === null) {// [!code focus]
        return User::query()->paginate(25);// [!code focus]
    }// [!code focus]

    //...
}
```

You can also use `hasSearch()` to check if a search has been applied.

## Applying Search

There are no built-in apply methods for search. The following examples show how
to use `getSearch()` with query builders, collections, and Laravel Scout.

### Query Builders

For Eloquent or query builders, you can add a `where` group over the columns you
want to search. Escape `%`, `_` and `\` so that the user's input is matched
literally:

```php
protected function dataset(): LengthAwarePaginator
{
    $query = User::query();

    $search = $this->getSearch(); // [!code focus]

    if ($search !== null) { // [!code focus]
        $term = '%' . addcslashes($search, '%_\\') . '%'; // [!code focus]

        $query->where(fn (Builder $query) => $query // [!code focus]
            ->where('name', 'like', $term) // [!code focus]
            ->orWhere('email', 'like', $term)); // [!code focus]
    } // [!code focus]

    return $this->applyOrderBy($query)->paginate(25);
}
```

### Collections

For collections, filter the rows by the fields you want to search. Rows can be
objects or arrays, so read them with `getColumnValue()`:

```php
protected function dataset(): Collection
{
    $rows = collect($this->usersService->all());

    $search = $this->getSearch(); // [!code focus]

    if ($search !== null) { // [!code focus]
        $searchable = collect(['name', 'email']); // [!code focus]

        $rows = $rows->filter(fn (mixed $row): bool => $searchable->contains( // [!code focus]
            fn (string $field) => str_contains( // [!code focus]
                mb_strtolower($this->getColumnValue($row, $field) ?? ''), // [!code focus]
                mb_strtolower($search), // [!code focus]
            ), // [!code focus]
        )); // [!code focus]
    } // [!code focus]

    return $this->applyFilters($rows);
}
```

### Laravel Scout

For [Laravel Scout](https://laravel.com/docs/scout), you can just pass the
search to the model's `search()` method:

```php
protected function dataset(): LengthAwarePaginator
{
    $search = $this->getSearch(); // [!code focus]

    $query = $search === null // [!code focus]
        ? User::query() // [!code focus]
        : User::search($search); // [!code focus]

    return $query->paginate(25);
}
```

Scout builders don't support every Eloquent method. To apply the grid's sorting
or eager loads, use Scout's `query()` callback:

```php
protected function dataset(): LengthAwarePaginator
{
    $search = $this->getSearch(); // [!code focus]

    if ($search === null) {
        return $this->applyOrderBy(User::query())->paginate(25);
    }

    return User::search($search) // [!code focus]
        ->query(fn (Builder $query) => $this->applyOrderBy($query)) // [!code focus]
        ->paginate(25); // [!code focus]
}
```

Search engines like Algolia or Meilisearch index the query in advance, so the
`query()` callback will not work. If you intend to use Scout with a search
engine, you'll need to write a custom coordinator to apply `getSorts()` and
`getFilters()` to the search engine's API.

## Search API

The following methods are available for programmatically controlling the search
state:

| Method                       | Visibility | Description                                                                |
| ---------------------------- | ---------- | -------------------------------------------------------------------------- |
| `search()`                   | public     | Applies the current query and returns to the first page.                   |
| `resetSearch()`              | public     | Clears the query and returns to the first page.                            |
| `hasSearch()`                | protected  | Returns true if a search is applied.                                       |
| `getSearch()`                | protected  | Returns the current search, or `null` until the minimum length is reached. |
| `minSearchChars(int $chars)` | protected  | Sets the minimum search length, defaults to `3`.                           |
| `getSearchRules()`           | protected  | Returns the current search validation rules for the grid.                  |
