---
title: Pagination
description:
  Pagination is built in to PiranhaGrid. Return a paginator from `dataset()`.
---

# Pagination

Pagination is built in to every grid, so there is no trait to add, and it builds
on Livewire's implementation. To paginate your `dataset()`, simply return a
paginator:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;

final class UsersGrid extends Component
{
    protected function configure(): void
    {
        $this->column('name', 'Name');
    }

    protected function dataset(): LengthAwarePaginator
    {
        return User::query()->paginate(25); // [!code focus]
    }
}
```

## Paginator Types

Both `paginate()` and `simplePaginate()` are supported:

| Paginator    | Method             | Renders                                                                        |
| ------------ | ------------------ | ------------------------------------------------------------------------------ |
| Length-aware | `paginate()`       | Page numbers, previous / next, and a "Showing 1 to 25 of 100 results" summary. |
| Simple       | `simplePaginate()` | Previous / next buttons only. It avoids the `count` query.                     |

## Page State

The current page is held in the grid's Livewire state, and is not synced with
the URL.

Whenever the user changes the search, filters, or sorting, the grid returns to
the first page. You can do the same yourself with Livewire's `resetPage()`:

```php
$this->resetPage();
```

## Scrolling on Page Change

For long pages, you can scroll the top of the grid back into view when the page
changes with `scrollToTopOnPagination()`:

```php
protected function configure(): void
{
    $this->scrollToTopOnPagination(); // defaults to off [!code focus]
}
```

## Paginating Collections

To paginate a collection, you'll need to manually wrap it in a supported
paginator:

```php
protected function dataset(): LengthAwarePaginator
{
    $users = $this->applyFilters(collect($this->usersService->all()));

    $page = $this->getPage(); // [!code focus]

    return new LengthAwarePaginator( // [!code focus]
        items: $users->forPage($page, 25)->values(), // [!code focus]
        total: $users->count(), // [!code focus]
        perPage: 25, // [!code focus]
        currentPage: $page, // [!code focus]
    ); // [!code focus]
}
```

## Custom Paginators

Paginators are detected with `hasPagination()`, which returns true for anything
that implements `Illuminate\Contracts\Pagination\Paginator`. Override it if you
need to support a custom paginator:

```php
protected function hasPagination(mixed $dataset): bool
{
    return $dataset instanceof MyPaginator || parent::hasPagination($dataset);
}
```

The appearance of the links is controlled by the theme's `pagination` view. See
[Themes](../themes/configure.md) for more information.

## Pagination API

The following methods are available for working with pagination:

| Method                                         | Visibility | Description                                                     |
| ---------------------------------------------- | ---------- | --------------------------------------------------------------- |
| `resetPage()`                                  | public     | Returns to the first page.                                      |
| `previousPage()`                               | public     | Goes to the previous page.                                      |
| `nextPage()`                                   | public     | Goes to the next page.                                          |
| `gotoPage(int $page)`                          | public     | Goes to a specific page.                                        |
| `getPage()`                                    | public     | Returns the current page.                                       |
| `hasPages()`                                   | protected  | Returns true if the dataset has more than one page.             |
| `hasPagination(mixed $dataset)`                | protected  | Returns true if the dataset is a paginator, override to extend. |
| `scrollToTopOnPagination(bool $scroll = true)` | protected  | Scrolls to the top of the grid when the page changes.           |

Pagination is built on top of Livewire's `WithPagination`, see the
[Livewire documentation](https://livewire.laravel.com/docs/pagination) for more.
