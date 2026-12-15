---
title: Connecting a Dataset
description:
  Connect a dataset to your PiranhaGrid component, using Eloquent, collections,
  or iterables.
---

# Connect a `dataset()`

## Decoupled Datasource

Unlike other data grid components, PiranhaGrid is not tightly coupled to
Eloquent or a database. Instead, it's designed to be a flexible and agnostic
interface to your data. This allows you to use PiranhaGrid with Eloquent models,
database queries, collections, or any iterable datasource.

In practice, this means that you can work with your data as you would normally
in any other Laravel context.

## Supported Datasets

The `dataset()` method is where you return your dataset. PiranhaGrid supports
datasets that are `iterable`, `Collection`, or `Paginator`. Records must be
arrays, objects, or Eloquent models.

### Eloquent & Database Query Builders

The simplest way to integrate PiranhaGrid is to return the result of an Eloquent
or Database Query:

```php
protected function dataset(): Collection
{
    return User::all();
}
```

Pagination is supported out-of-the-box:

```php
protected function dataset(): LengthAwarePaginator
{
    return User::paginate();
}
```

Query builder methods can be used to apply filters, sorts, and eager loading to
your dataset:

```php
protected function dataset(): LengthAwarePaginator
    $query = User::query()
        |> $this->applyEagerLoads(...)
        |> $this->applyQueryFilters(...)
        |> $this->applyOrderBy(...);

    return $query->paginate();
}
```

#### Models

When reading models from your dataset, PiranhaGrid will serialize them to arrays
using the `toArray()` method. Alternatively, you can implement
`Piranha\Grid\Contracts\GridArrayable` on your models and use a `toGridArray()`
method instead.

### Collections

If, for example, you have a service that returns a `collection` of DTOs,
PiranhaGrid provides counterparts to the query builder methods for filtering and
sorting:

```php
protected function dataset(): Collection
    return $this->usersService->all()
        |> $this->applyFilters(...)
        |> $this->applySortBy(...);
}
```

Structured query data can also be passed to your service layer if need to keep
business logic out of your grid component:

```php
protected function dataset(): Collection
    return $this->usersService->query(
        filters: $this->getFilters(),
        sorts: $this->getSorts(),
    );
}
```

### Iterables

Additionally, any `iterable` can be used as a dataset:

```php
protected function dataset(): iterable
    return [...];
}
```
